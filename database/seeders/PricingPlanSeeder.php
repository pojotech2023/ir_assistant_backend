<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'price' => 49.00,
                'billing_period' => 'monthly',
                'features' => ['Search Industrial Court awards', 'Key principles library', 'Basic templates'],
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'price' => 149.00,
                'billing_period' => 'monthly',
                'features' => ['Everything in Starter', 'AI Assistant', 'Full template library', 'Priority support'],
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'price' => 399.00,
                'billing_period' => 'monthly',
                'features' => ['Everything in Professional', 'Multiple seats', 'Dedicated consultant', 'Custom onboarding'],
            ],
        ];

        foreach ($plans as $plan) {
            PricingPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
