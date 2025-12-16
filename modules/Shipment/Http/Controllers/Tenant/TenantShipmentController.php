<?php

declare(strict_types=1);

namespace Modules\Shipment\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Courier\Models\Courier;
use Modules\Customer\Models\Customer;
use Modules\Master\Models\AuditLog;
use App\Services\Pricing\PricingEngine;
use Modules\Shipment\Models\Shipment;
use Modules\Shipment\Models\ShipmentCourierHistory;
use Modules\Shipment\Models\ShipmentLeg;

class TenantShipmentController extends Controller
{
    public function __construct(private PricingEngine $pricingEngine)
    {
    }
    public function index(): View
    {
        $tenantId = TenantContext::id();

        $shipments = Shipment::query()
            ->with(['customer', 'currentCourier'])
            ->where('tenant_id', $tenantId)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('shipment::tenant.index', [
            'shipments' => $shipments,
        ]);
    }

    public function create(): View
    {
        $customers = Customer::query()
            ->orderBy('name')
            ->get();

        return view('shipment::tenant.create', [
            'customers' => $customers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = TenantContext::id();

        $data = $this->validateShipment($request);

        $reference = $this->generateReference($tenantId);

        DB::transaction(function () use ($tenantId, $data, $reference, $request): void {
            $shipment = Shipment::query()->create(array_merge($data, [
                'tenant_id' => $tenantId,
                'reference' => $reference,
                'status' => 'draft',
            ]));

            $this->createLegs($shipment, $request);

            // Fiyat hesapla
            $this->pricingEngine->calculate($shipment);

            if ($request->user()) {
                AuditLog::record(
                    $request->user()->id,
                    'shipment_created',
                    'Gönderi oluşturuldu: ' . $shipment->display_reference,
                    $request->ip(),
                    $request->userAgent()
                );
            }
        });

        return redirect()
            ->route('tenant.shipments.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Gönderi başarıyla oluşturuldu.');
    }

    public function show($tenant, Shipment $shipment): View
    {
        $shipment->load([
            'customer',
            'currentCourier',
            'legs',
            'courierHistory.toCourier',
            'courierHistory.fromCourier',
        ]);

        $couriers = Courier::query()
            ->whereHas('tenants', fn ($q) => $q->where('tenants.id', TenantContext::id()))
            ->orderBy('first_name')
            ->get();

        return view('shipment::tenant.show', [
            'shipment' => $shipment,
            'couriers' => $couriers,
        ]);
    }

    public function edit($tenant, Shipment $shipment): View
    {
        $shipment->load(['legs', 'currentCourier', 'customer']);

        $customers = Customer::query()
            ->orderBy('name')
            ->get();

        return view('shipment::tenant.edit', [
            'shipment' => $shipment,
            'customers' => $customers,
        ]);
    }

    public function update(Request $request, $tenant, Shipment $shipment): RedirectResponse
    {
        $data = $this->validateShipment($request, ignoreReference: $shipment->reference);

        DB::transaction(function () use ($shipment, $data, $request): void {
            $shipment->update($data);

            // Basit yaklaşım: mevcut bacakları sil, yeniden oluştur
            $shipment->legs()->delete();
            $this->createLegs($shipment, $request);

            // Fiyat hesapla
            $this->pricingEngine->calculate($shipment);

            if ($request->user()) {
                AuditLog::record(
                    $request->user()->id,
                    'shipment_updated',
                    'Gönderi güncellendi: ' . $shipment->display_reference,
                    $request->ip(),
                    $request->userAgent()
                );
            }
        });

        return redirect()
            ->route('tenant.shipments.show', ['tenant' => $request->route('tenant'), 'shipment' => $shipment->id])
            ->with('status', 'Gönderi güncellendi.');
    }

    public function destroy(Request $request, $tenant, Shipment $shipment): RedirectResponse
    {
        $ref = $shipment->display_reference;
        $shipment->delete();

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'shipment_deleted',
                'Gönderi silindi: ' . $ref,
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()
            ->route('tenant.shipments.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Gönderi silindi.');
    }

    public function price(Request $request, $tenant, Shipment $shipment): RedirectResponse
    {
        $result = $this->pricingEngine->calculate($shipment);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'shipment_priced',
                'Gönderi fiyatı hesaplandı: ' . $shipment->display_reference . ' = ' . $result->final . ' ' . $result->currency,
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Fiyat yeniden hesaplandı.');
    }

    public function assignCourier(Request $request, $tenant, Shipment $shipment): RedirectResponse
    {
        $data = $request->validate([
            'courier_id' => ['nullable', 'integer', 'exists:couriers,id'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $tenantId = TenantContext::id();
        $newCourierId = $data['courier_id'] ?? null;

        if ($newCourierId !== null) {
            $allowed = Courier::query()
                ->where('id', $newCourierId)
                ->whereHas('tenants', fn ($q) => $q->where('tenants.id', $tenantId))
                ->exists();
            if (!$allowed) {
                abort(403, 'Bu kurye bu tenant için geçerli değil.');
            }
        }

        DB::transaction(function () use ($shipment, $newCourierId, $request, $tenantId): void {
            $oldCourier = $shipment->currentCourier;

            $shipment->current_courier_id = $newCourierId;
            $shipment->save();

            ShipmentCourierHistory::query()->create([
                'tenant_id' => $tenantId,
                'shipment_id' => $shipment->id,
                'from_courier_id' => $oldCourier?->id,
                'to_courier_id' => $newCourierId,
                'changed_by_user_id' => $request->user()?->id,
                'reason' => $request->input('reason'),
            ]);

            if ($oldCourier) {
                $oldCourier->active_task_count = max(0, $oldCourier->active_task_count - 1);
                $oldCourier->save();
            }

            if ($newCourierId) {
                $newCourier = Courier::query()->find($newCourierId);
                if ($newCourier) {
                    $newCourier->active_task_count = ($newCourier->active_task_count ?? 0) + 1;
                    $newCourier->save();
                }
            }

            if ($request->user()) {
                AuditLog::record(
                    $request->user()->id,
                    'shipment_courier_assigned',
                    'Gönderi kurye ataması değişti: ' . $shipment->display_reference . ' (' . ($oldCourier?->id ?? '-') . ' → ' . ($newCourierId ?? '-') . ')',
                    $request->ip(),
                    $request->userAgent()
                );
            }
        });

        return redirect()->back()->with('status', 'Kurye ataması güncellendi.');
    }

    public function updateStatus(Request $request, $tenant, Shipment $shipment): RedirectResponse
    {
        $data = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    'draft',
                    'pending_pickup',
                    'assigned_to_courier',
                    'on_way_to_pickup',
                    'at_pickup',
                    'picked_up',
                    'on_way_to_delivery',
                    'at_delivery',
                    'delivered',
                    'cancelled',
                    'returned',
                ]),
            ],
        ]);

        $oldStatus = $shipment->status;
        $shipment->status = $data['status'];
        $shipment->save();

        if (in_array($shipment->status, ['delivered', 'cancelled', 'returned'], true) && $shipment->current_courier_id) {
            $courier = $shipment->currentCourier;
            if ($courier) {
                $courier->active_task_count = max(0, $courier->active_task_count - 1);
                $courier->save();
            }
        }

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'shipment_status_changed',
                'Gönderi durumu değişti: ' . $shipment->display_reference . ' (' . $oldStatus . ' → ' . $shipment->status . ')',
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()->back()->with('status', 'Gönderi durumu güncellendi.');
    }

    protected function validateShipment(Request $request, ?string $ignoreReference = null): array
    {
        $referenceRule = Rule::unique('shipments', 'reference');
        if ($ignoreReference) {
            $referenceRule = $referenceRule->ignore($ignoreReference, 'reference');
        }

        return $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'reference' => ['nullable', 'string', 'max:50', $referenceRule],
            'external_reference' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:30'],
            'is_return' => ['boolean'],
            'origin_contact_name' => ['required', 'string', 'max:100'],
            'origin_contact_phone' => ['required', 'string', 'max:30'],
            'origin_address' => ['required', 'string'],
            'destination_contact_name' => ['required', 'string', 'max:100'],
            'destination_contact_phone' => ['required', 'string', 'max:30'],
            'destination_address' => ['required', 'string'],
            'estimated_price' => ['nullable', 'numeric'],
            'currency' => ['nullable', 'string', 'max:3'],
            'current_courier_id' => ['nullable', 'integer', 'exists:couriers,id'],
            'requested_pickup_at' => ['nullable', 'date'],
            'requested_delivery_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'metadata' => ['nullable', 'array'],
            'legs' => ['nullable', 'array'],
            'legs.*.sequence' => ['nullable', 'integer'],
            'legs.*.from_type' => ['nullable', 'string', 'max:30'],
            'legs.*.to_type' => ['nullable', 'string', 'max:30'],
            'legs.*.from_description' => ['nullable', 'string'],
            'legs.*.to_description' => ['nullable', 'string'],
            'legs.*.planned_pickup_at' => ['nullable', 'date'],
            'legs.*.planned_delivery_at' => ['nullable', 'date'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'volume_dm3' => ['nullable', 'numeric', 'min:0'],
            'item_count' => ['nullable', 'integer', 'min:1'],
            'campaign_code' => ['nullable', 'string', 'max:50'],
        ]);
    }

    protected function createLegs(Shipment $shipment, Request $request): void
    {
        $tenantId = TenantContext::id();
        $legs = $request->input('legs');

        if (is_array($legs) && count($legs) > 0) {
            $sequence = 1;
            foreach ($legs as $leg) {
                ShipmentLeg::query()->create([
                    'tenant_id' => $tenantId,
                    'shipment_id' => $shipment->id,
                    'sequence' => $leg['sequence'] ?? $sequence++,
                    'from_type' => $leg['from_type'] ?? 'origin',
                    'to_type' => $leg['to_type'] ?? 'destination',
                    'from_description' => $leg['from_description'] ?? $shipment->origin_address,
                    'to_description' => $leg['to_description'] ?? $shipment->destination_address,
                    'status' => 'pending',
                    'planned_pickup_at' => $leg['planned_pickup_at'] ?? null,
                    'planned_delivery_at' => $leg['planned_delivery_at'] ?? null,
                ]);
            }
            return;
        }

        ShipmentLeg::query()->create([
            'tenant_id' => $tenantId,
            'shipment_id' => $shipment->id,
            'sequence' => 1,
            'from_type' => 'origin',
            'to_type' => 'destination',
            'from_description' => $shipment->origin_address,
            'to_description' => $shipment->destination_address,
            'status' => 'pending',
            'planned_pickup_at' => $shipment->requested_pickup_at,
            'planned_delivery_at' => $shipment->requested_delivery_at,
        ]);
    }

    protected function generateReference(int $tenantId): string
    {
        return 'SHP-' . now()->format('Ymd') . '-' . $tenantId . '-' . uniqid();
    }
}
