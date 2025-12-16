<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerAddress;
use Modules\Master\Models\AuditLog;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::query();

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('company_name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderByDesc('created_at')->paginate(20);

        return view('customer::index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('customer::create');
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = TenantContext::id();

        $data = $this->validateCustomer($request, tenantId: $tenantId);

        $customer = Customer::query()->create($data);

        if ($request->filled('address_line')) {
            $this->createAddress($request, $customer->id, $tenantId);
        }

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'customer_created',
                'Müşteri oluşturuldu: ' . ($customer->display_name ?: $customer->id),
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()
            ->route('tenant.customers.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Müşteri başarıyla oluşturuldu.');
    }

    public function edit(Customer $customer): View
    {
        $customer->load(['addresses', 'notes.user', 'files']);

        return view('customer::edit', [
            'customer' => $customer,
        ]);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $tenantId = TenantContext::id();

        $data = $this->validateCustomer($request, $customer->id, $tenantId);

        $customer->update($data);

        if ($request->filled('address_line')) {
            $this->syncDefaultAddress($request, $customer->id, $tenantId);
        }

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'customer_updated',
                'Müşteri güncellendi: ' . ($customer->display_name ?: $customer->id),
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()
            ->route('tenant.customers.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Müşteri güncellendi.');
    }

    public function destroy(Request $request, Customer $customer): RedirectResponse
    {
        $displayName = $customer->display_name ?: (string) $customer->id;
        $customer->addresses()->delete();
        $customer->delete();

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'customer_deleted',
                'Müşteri silindi: ' . $displayName,
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()
            ->route('tenant.customers.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Müşteri silindi.');
    }

    protected function validateCustomer(Request $request, ?int $ignoreId = null, ?int $tenantId = null): array
    {
        $tenantId ??= TenantContext::id();

        $typeRule = ['required', 'string', Rule::in(['individual', 'corporate'])];
        $workTypeRule = ['nullable', 'string', Rule::in(['contract', 'spot'])];

        $uniquePhoneRule = Rule::unique('customers', 'phone')
            ->where(fn ($q) => $q->where('tenant_id', $tenantId));
        if ($ignoreId !== null) {
            $uniquePhoneRule = $uniquePhoneRule->ignore($ignoreId);
        }

        $rules = [
            'type' => $typeRule,
            'work_type' => $workTypeRule,
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', $uniquePhoneRule],
            'phone_alt' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'whatsapp_phone' => ['nullable', 'string', 'max:30'],
            'tax_number' => ['nullable', 'string', 'max:50'],
            'tax_number_type' => ['nullable', 'string', 'max:10'],
            'tax_office' => ['nullable', 'string', 'max:100'],
            'e_invoice_enabled' => ['boolean'],
            'default_payment_method' => ['nullable', 'string', 'max:20'],
            'payment_term_days' => ['nullable', 'integer'],
            'credit_limit' => ['nullable', 'numeric'],
            'is_on_account_allowed' => ['boolean'],
            'status' => ['nullable', 'string', 'max:20'],
            'risk_level' => ['nullable', 'string', 'max:20'],
            'segment' => ['nullable', 'string', 'max:20'],
            'source' => ['nullable', 'string', 'max:50'],
            'tags' => ['nullable', 'array'],
            'contract_code' => ['nullable', 'string', 'max:50'],
            'contract_start_at' => ['nullable', 'date'],
            'contract_end_at' => ['nullable', 'date'],
            'contract_min_volume' => ['nullable', 'integer'],
            'contract_notes' => ['nullable', 'string'],
            'discount_type' => ['nullable', 'string', 'max:20'],
            'discount_value' => ['nullable', 'numeric'],
            'allow_global_campaigns' => ['boolean'],
            'allow_custom_campaigns' => ['boolean'],
            'campaign_group' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'address_line' => ['nullable', 'string'],
            'address_label' => ['nullable', 'string', 'max:100'],
            'address_city' => ['nullable', 'string', 'max:100'],
            'address_district' => ['nullable', 'string', 'max:100'],
            'address_phone' => ['nullable', 'string', 'max:30'],
            'address_contact' => ['nullable', 'string', 'max:255'],
        ];

        $data = $request->validate($rules);

        if ($data['type'] === 'individual') {
            $request->validate([
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
            ]);
        }

        if ($data['type'] === 'corporate') {
            $request->validate([
                'company_name' => ['required', 'string', 'max:255'],
                'contact_name' => ['required', 'string', 'max:255'],
                'tax_number' => ['required', 'string', 'max:50'],
            ]);
        }

        if (!isset($data['status']) || $data['status'] === null) {
            $data['status'] = 'active';
        }

        if (!isset($data['work_type']) || $data['work_type'] === null) {
            $data['work_type'] = 'spot';
        }

        $data['tenant_id'] = $tenantId;

        return $data;
    }

    protected function createAddress(Request $request, int $customerId, ?int $tenantId = null): void
    {
        $tenantId ??= TenantContext::id();

        CustomerAddress::query()->create([
            'tenant_id' => $tenantId,
            'customer_id' => $customerId,
            'label' => $request->input('address_label', 'Adres'),
            'contact_name' => $request->input('address_contact'),
            'phone' => $request->input('address_phone'),
            'city' => $request->input('address_city', ''),
            'district' => $request->input('address_district', ''),
            'neighborhood' => $request->input('address_neighborhood'),
            'address_line' => $request->input('address_line', ''),
            'postal_code' => $request->input('address_postal_code'),
            'is_default' => true,
            'is_pickup_location' => true,
            'is_delivery_location' => true,
        ]);
    }

    protected function syncDefaultAddress(Request $request, int $customerId, ?int $tenantId = null): void
    {
        $tenantId ??= TenantContext::id();

        $addressData = [
            'tenant_id' => $tenantId,
            'customer_id' => $customerId,
            'label' => $request->input('address_label', 'Adres'),
            'contact_name' => $request->input('address_contact'),
            'phone' => $request->input('address_phone'),
            'city' => $request->input('address_city', ''),
            'district' => $request->input('address_district', ''),
            'neighborhood' => $request->input('address_neighborhood'),
            'address_line' => $request->input('address_line', ''),
            'postal_code' => $request->input('address_postal_code'),
            'is_default' => true,
            'is_pickup_location' => true,
            'is_delivery_location' => true,
        ];

        $existing = CustomerAddress::query()
            ->where('customer_id', $customerId)
            ->where('tenant_id', $tenantId)
            ->orderBy('id')
            ->first();

        if ($existing) {
            $existing->update($addressData);
        } else {
            CustomerAddress::query()->create($addressData);
        }
    }
}
