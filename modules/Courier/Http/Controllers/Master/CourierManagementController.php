<?php

declare(strict_types=1);

namespace Modules\Courier\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Courier\Models\Courier;
use Modules\Master\Models\AuditLog;
use Modules\Tenant\Models\Tenant;

class CourierManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Courier::query();

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($vehicle = $request->string('vehicle_type')->toString()) {
            $query->where('vehicle_type', $vehicle);
        }
        if ($employment = $request->string('employment_type')->toString()) {
            $query->where('employment_type', $employment);
        }

        $couriers = $query->orderByDesc('created_at')->paginate(20);

        return view('courier::master.index', [
            'couriers' => $couriers,
            'tenants' => Tenant::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('courier::master.create', [
            'tenants' => Tenant::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCourier($request);

        $courier = Courier::query()->create($data);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'courier_created',
                'Kurye oluşturuldu: #' . $courier->id . ' / ' . $courier->display_name,
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->route('master.couriers.index')->with('status', 'Kurye oluşturuldu.');
    }

    public function edit(Courier $courier): View
    {
        $courier->load('tenants');

        return view('courier::master.edit', [
            'courier' => $courier,
            'tenants' => Tenant::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Courier $courier): RedirectResponse
    {
        $data = $this->validateCourier($request, $courier->id);

        $courier->update($data);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'courier_updated',
                'Kurye güncellendi: #' . $courier->id . ' / ' . $courier->display_name,
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->route('master.couriers.index')->with('status', 'Kurye güncellendi.');
    }

    public function destroy(Request $request, Courier $courier): RedirectResponse
    {
        $id = $courier->id;
        $name = $courier->display_name;
        $courier->tenants()->detach();
        $courier->delete();

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'courier_deleted',
                'Kurye silindi: #' . $id . ' / ' . $name,
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->route('master.couriers.index')->with('status', 'Kurye silindi.');
    }

    public function attachTenant(Request $request, Courier $courier, Tenant $tenant): RedirectResponse
    {
        $courier->tenants()->syncWithoutDetaching([
            $tenant->id => ['status' => 'active'],
        ]);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'courier_tenant_attached',
                'Kurye #' . $courier->id . ' tenant #' . $tenant->id . ' ile ilişkilendirildi.',
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Tenant ilişkilendirildi.');
    }

    public function detachTenant(Request $request, Courier $courier, Tenant $tenant): RedirectResponse
    {
        $courier->tenants()->detach($tenant->id);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'courier_tenant_detached',
                'Kurye #' . $courier->id . ' tenant #' . $tenant->id . ' ilişiği kesildi.',
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Tenant ilişiği kesildi.');
    }

    protected function validateCourier(Request $request, ?int $ignoreId = null): array
    {
        $uniquePhone = Rule::unique('couriers', 'phone');
        if ($ignoreId !== null) {
            $uniquePhone = $uniquePhone->ignore($ignoreId);
        }

        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:50'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', $uniquePhone],
            'phone_alt' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'vehicle_type' => ['required', 'string', 'max:30'],
            'vehicle_plate' => ['nullable', 'string', 'max:20'],
            'employment_type' => ['nullable', 'string', 'max:30'],
            'contract_type' => ['nullable', 'string', 'max:30'],
            'status' => ['nullable', 'string', 'max:20'],
            'workflow_state' => ['nullable', 'string', 'max:50'],
            'is_online' => ['nullable', 'boolean'],
            'active_task_count' => ['nullable', 'integer'],
            'rating' => ['nullable', 'numeric'],
            'total_deliveries' => ['nullable', 'integer'],
            'total_distance_km' => ['nullable', 'numeric'],
            'base_fee' => ['nullable', 'numeric'],
            'per_delivery_fee' => ['nullable', 'numeric'],
            'per_km_fee' => ['nullable', 'numeric'],
            'payment_config' => ['nullable', 'array'],
            'notes' => ['nullable', 'string'],
        ]);

        if (!isset($data['status']) || $data['status'] === null) {
            $data['status'] = 'active';
        }
        if (!isset($data['employment_type']) || $data['employment_type'] === null) {
            $data['employment_type'] = 'freelance';
        }
        if (!isset($data['workflow_state']) || $data['workflow_state'] === null) {
            $data['workflow_state'] = 'idle';
        }
        if (!isset($data['active_task_count']) || $data['active_task_count'] === null) {
            $data['active_task_count'] = 0;
        }

        return $data;
    }
}
