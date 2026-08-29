<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DealStage;

class DealStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stages = [
            [
                'name' => 'Lead',
                'order' => 1,
                'color' => '#6366f1',
                'is_default' => true,
            ],
            [
                'name' => 'Qualified',
                'order' => 2,
                'color' => '#8b5cf6',
                'is_default' => false,
            ],
            [
                'name' => 'Proposal',
                'order' => 3,
                'color' => '#ec4899',
                'is_default' => false,
            ],
            [
                'name' => 'Negotiation',
                'order' => 4,
                'color' => '#f59e0b',
                'is_default' => false,
            ],
            [
                'name' => 'Closed Won',
                'order' => 5,
                'color' => '#10b981',
                'is_default' => false,
            ],
            [
                'name' => 'Closed Lost',
                'order' => 6,
                'color' => '#ef4444',
                'is_default' => false,
            ],
        ];

        foreach ($stages as $stage) {
            DealStage::firstOrCreate(
                ['name' => $stage['name']],
                $stage
            );
        }
    }
}
