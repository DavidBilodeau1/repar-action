<?php

namespace Database\Seeders;

use App\Models\ReparAction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReparActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'event_date' => now()->addDays(7)->setTime(18, 0),
                'location' => 'Community Center',
                'address' => '123 Main Street, Montreal, QC',
                'max_items' => 20,
                'max_reparacteurs' => 5,
                'status' => 'upcoming',
            ],
            [
                'event_date' => now()->addDays(21)->setTime(18, 0),
                'location' => 'Public Library',
                'address' => '456 Oak Avenue, Montreal, QC',
                'max_items' => 15,
                'max_reparacteurs' => 4,
                'status' => 'upcoming',
            ],
            [
                'event_date' => now()->addDays(35)->setTime(19, 0),
                'location' => 'Community Center',
                'address' => '123 Main Street, Montreal, QC',
                'max_items' => 20,
                'max_reparacteurs' => 5,
                'status' => 'upcoming',
            ],
        ];

        foreach ($events as $event) {
            ReparAction::create($event);
        }
    }
}
