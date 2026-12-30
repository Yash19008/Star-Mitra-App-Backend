<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Plan;
use App\Models\PlanVariant;
use Carbon\Carbon;

class PlanMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Remove all unnecessary plans and variants
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        PlanVariant::truncate();
        Plan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Insert all 24 app constants into plans table
        $plans = [
            [
                'id' => 1,
                'name' => 'Super Star Secure',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'Super Star Preferred',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'Super Star Classic',
                'is_active' => true,
                'in_development' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'name' => 'Smart Health Pro',
                'is_active' => true,
                'in_development' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'name' => 'Assure',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'name' => 'Comprehensive',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 7,
                'name' => 'Family Health Optima',
                'is_active' => true,
                'in_development' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 8,
                'name' => 'Young Star Gold',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 9,
                'name' => 'Women Care',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 10,
                'name' => 'Premier',
                'is_active' => true,
                'in_development' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 11,
                'name' => 'Arogya Sanjeevani',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 12,
                'name' => 'Medi Classic',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 13,
                'name' => 'Senior Citizen',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 14,
                'name' => 'Cardiac Care',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 15,
                'name' => 'Cancer Care Gold',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 16,
                'name' => 'Super Surplus',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 17,
                'name' => 'Diabetes Safe',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 18,
                'name' => 'Special Care',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 19,
                'name' => 'Special Care Gold',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 20,
                'name' => 'Star Out Patient Care',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 21,
                'name' => 'Hospital Cash',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 22,
                'name' => 'Criticare Plus',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 23,
                'name' => 'Individual Personal Accident',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 24,
                'name' => 'Family Accident Care',
                'is_active' => false,
                'in_development' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('plans')->insert($plans);

        // 3. Insert plan variants
        $variants = [
            [
                'id' => 1,
                'plan_id' => 1,
                'name' => 'Secure',
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'plan_id' => 2,
                'name' => 'Preferred',
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'plan_id' => 3,
                'name' => 'Classic',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('plan_variants')->insert($variants);
    }
}
