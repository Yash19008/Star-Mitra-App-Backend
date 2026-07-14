<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProposalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            'PROPOSAL SENT',
            'CONVERTED',
            'NOT INTERESTED',
            'REJECTED BY CO.',
            'PORTABILITY DUE'
        ];

        foreach ($statuses as $status) {
            \Illuminate\Support\Facades\DB::table('proposal_statuses')->insert([
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
