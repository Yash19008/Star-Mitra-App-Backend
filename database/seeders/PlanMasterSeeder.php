<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $proposals = \App\Models\Proposal::select('plan_name', 'plan_variant')
            ->whereNotNull('plan_name')
            ->where('plan_name', '!=', '')
            ->distinct()
            ->get();

        foreach ($proposals as $proposal) {
            $plan = \App\Models\Plan::firstOrCreate([
                'name' => trim($proposal->plan_name)
            ]);

            if (!empty($proposal->plan_variant)) {
                \App\Models\PlanVariant::firstOrCreate([
                    'plan_id' => $plan->id,
                    'name' => trim($proposal->plan_variant)
                ]);
            }
        }
    }
}
