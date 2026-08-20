<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PricingPlanController extends Controller
{
    public function index(): View
    {
        return view('admin.pricing-plans.index', [
            'active' => 'pricing-plans',
            'plans' => PricingPlan::orderBy('price')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pricing-plans.create', ['active' => 'pricing-plans']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);
        $data['features'] = $this->parseFeatures($request);
        $data['is_active'] = $request->boolean('is_active');

        PricingPlan::create($data);

        return redirect()->route('admin.pricing-plans')->with('status', 'Pricing plan created.');
    }

    public function edit(PricingPlan $pricingPlan): View
    {
        return view('admin.pricing-plans.edit', ['active' => 'pricing-plans', 'plan' => $pricingPlan]);
    }

    public function update(Request $request, PricingPlan $pricingPlan): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);
        $data['features'] = $this->parseFeatures($request);
        $data['is_active'] = $request->boolean('is_active');

        $pricingPlan->update($data);

        return redirect()->route('admin.pricing-plans')->with('status', 'Pricing plan updated.');
    }

    public function destroy(PricingPlan $pricingPlan): RedirectResponse
    {
        $pricingPlan->delete();

        return back()->with('status', 'Pricing plan deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_period' => ['required', 'string', 'max:50'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }

    private function parseFeatures(Request $request): array
    {
        return collect(explode("\n", (string) $request->input('features')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
