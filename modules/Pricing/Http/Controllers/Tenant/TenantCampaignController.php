<?php

declare(strict_types=1);

namespace Modules\Pricing\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Pricing\Models\Campaign;

class TenantCampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::query()
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('pricing::tenant.campaigns.index', [
            'campaigns' => $campaigns,
        ]);
    }

    public function create(): View
    {
        return view('pricing::tenant.campaigns.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = TenantContext::id();

        $data = $this->validateCampaign($request, $tenantId);
        Campaign::query()->create(array_merge($data, [
            'tenant_id' => $tenantId,
        ]));

        return redirect()->route('tenant.campaigns.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Kampanya eklendi.');
    }

    public function edit(Campaign $campaign): View
    {
        return view('pricing::tenant.campaigns.edit', [
            'campaign' => $campaign,
        ]);
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $tenantId = TenantContext::id();
        if ($campaign->tenant_id !== $tenantId) {
            abort(403);
        }

        $data = $this->validateCampaign($request, $tenantId, $campaign->id);
        $campaign->update($data);

        return redirect()->route('tenant.campaigns.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Kampanya güncellendi.');
    }

    public function destroy(Request $request, Campaign $campaign): RedirectResponse
    {
        $tenantId = TenantContext::id();
        if ($campaign->tenant_id !== $tenantId) {
            abort(403);
        }

        $campaign->delete();

        return redirect()->route('tenant.campaigns.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Kampanya silindi.');
    }

    protected function validateCampaign(Request $request, int $tenantId, ?int $ignoreId = null): array
    {
        $codeRule = Rule::unique('campaigns', 'code')->where('tenant_id', $tenantId);
        if ($ignoreId) {
            $codeRule = $codeRule->ignore($ignoreId);
        }

        return $request->validate([
            'code' => ['required', 'string', 'max:50', $codeRule],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date'],
            'max_usage' => ['nullable', 'integer', 'min:0'],
            'per_customer_max_usage' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
