<?php

declare(strict_types=1);

namespace Modules\Pricing\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Pricing\Models\PricingRule;

class TenantPricingRuleController extends Controller
{
    public function index(): View
    {
        $rules = PricingRule::query()
            ->orderBy('rule_type')
            ->orderBy('name')
            ->paginate(20);

        return view('pricing::tenant.index', [
            'rules' => $rules,
        ]);
    }

    public function create(): View
    {
        return view('pricing::tenant.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = TenantContext::id();

        $data = $this->validateRule($request);
        PricingRule::query()->create(array_merge($data, [
            'tenant_id' => $tenantId,
        ]));

        return redirect()->route('tenant.pricing_rules.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Kural eklendi.');
    }

    public function edit(PricingRule $rule): View
    {
        return view('pricing::tenant.edit', [
            'rule' => $rule,
        ]);
    }

    public function update(Request $request, PricingRule $rule): RedirectResponse
    {
        $data = $this->validateRule($request);
        $rule->update($data);

        return redirect()->route('tenant.pricing_rules.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Kural güncellendi.');
    }

    public function destroy(Request $request, PricingRule $rule): RedirectResponse
    {
        $rule->delete();

        return redirect()->route('tenant.pricing_rules.index', ['tenant' => $request->route('tenant')])
            ->with('status', 'Kural silindi.');
    }

    protected function validateRule(Request $request): array
    {
        return $request->validate([
            'rule_type' => ['required', Rule::in(['base', 'distance'])],
            'name' => ['required', 'string', 'max:100'],
            'value_type' => ['required', Rule::in(['fixed', 'per_unit', 'percent'])],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'min_value' => ['nullable', 'numeric'],
            'max_value' => ['nullable', 'numeric'],
            'conditions' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
