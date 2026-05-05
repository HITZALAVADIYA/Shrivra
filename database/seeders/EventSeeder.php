<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'title' => 'Laravel Conference 2023',
            'description' => 'A great conference about Laravel.',
            'manager_id' => 1,
            'unique_code' => 'LARACON2023',
            'event_date' => '2023-10-15',
            'event_time' => '14:00:00',
            'location' => 'New York',
            'latitude' => 40.7128,
            'longitude' => -74.0060,
            'category' => 'Technology',
        ]);

        Event::create([
            'title' => 'Music Festival',
            'description' => 'Enjoy live music from top artists.',
            'manager_id' => 1,
            'unique_code' => 'MUSICFEST',
            'event_date' => '2023-11-20',
            'event_time' => '18:30:00',
            'location' => 'Los Angeles',
            'latitude' => 34.0522,
            'longitude' => -118.2437,
            'category' => 'Entertainment',
        ]);
    }
}
