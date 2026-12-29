<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Seed sample catering event bookings.
     */
    public function run(): void
    {
        $demoCustomer = User::where('email', 'customer@saffronsage.com')->first();

        $samples = [
            [
                'customer_name' => 'Aarav & Meera Patel',
                'customer_email' => 'meera.patel@example.com',
                'customer_phone' => '+1 (415) 555-0142',
                'event_type' => 'Wedding',
                'event_date' => now()->addDays(14)->format('Y-m-d'),
                'venue' => 'Rosewood Conservatory Pavilion',
                'guest_count' => 240,
                'menu_package' => 'Platinum Royal Gala',
                'estimated_cost' => 20400.00,
                'status' => 'confirmed',
                'notes' => '15 nut-free plated meals and dedicated mocktail welcome bar.',
            ],
            [
                'customer_name' => 'Elena Rostova (Vertex Tech)',
                'customer_email' => 'events@vertextech.io',
                'customer_phone' => '+1 (650) 555-0188',
                'event_type' => 'Conference & Seminar',
                'event_date' => now()->addDays(4)->format('Y-m-d'),
                'venue' => 'Metro Innovation Hub - Hall B',
                'guest_count' => 120,
                'menu_package' => 'Executive Corporate Lunch',
                'estimated_cost' => 3360.00,
                'status' => 'in_progress',
                'notes' => 'Setup required by 10:30 AM. Include 25 vegan lunch boxes.',
            ],
            [
                'customer_name' => 'Marcus Vance',
                'customer_email' => 'marcus.vance@example.com',
                'customer_phone' => '+1 (312) 555-0194',
                'event_type' => 'Birthday Party',
                'event_date' => now()->addDays(9)->format('Y-m-d'),
                'venue' => 'Skyline Loft Terrace',
                'guest_count' => 65,
                'menu_package' => 'Cocktail & Canapes',
                'estimated_cost' => 3120.00,
                'status' => 'pending',
                'notes' => 'Awaiting final confirmation on rooftop elevator access.',
            ],
            [
                'customer_name' => 'Priya Nair',
                'customer_email' => 'priya.nair@example.com',
                'customer_phone' => '+1 (206) 555-0127',
                'event_type' => 'Anniversary',
                'event_date' => now()->addDays(22)->format('Y-m-d'),
                'venue' => 'Harborview Garden Villa',
                'guest_count' => 90,
                'menu_package' => 'Vegetarian Heritage Feast',
                'estimated_cost' => 3780.00,
                'status' => 'confirmed',
                'notes' => 'Pure vegetarian menu with live chaat counter.',
            ],
            [
                'customer_name' => 'Daniel Brooks',
                'customer_email' => 'dbrooks@northstar.co',
                'customer_phone' => '+1 (646) 555-0165',
                'event_type' => 'Corporate Event',
                'event_date' => now()->addDays(1)->format('Y-m-d'),
                'venue' => 'Grand Central Ballroom',
                'guest_count' => 150,
                'menu_package' => 'Gold Plated Dinner',
                'estimated_cost' => 8250.00,
                'status' => 'confirmed',
                'notes' => 'VIP head table of 12 with early tasting at 5:30 PM.',
            ],
            [
                'customer_name' => 'Sophia Alverez',
                'customer_email' => 'sophia.alverez@example.com',
                'customer_phone' => '+1 (305) 555-0113',
                'event_type' => 'Engagement',
                'event_date' => now()->addDays(35)->format('Y-m-d'),
                'venue' => 'Villa Blanca Courtyard',
                'guest_count' => 110,
                'menu_package' => 'Silver Buffet',
                'estimated_cost' => 3850.00,
                'status' => 'cancelled',
                'notes' => 'Client postponed venue reservation.',
            ],
        ];

        foreach ($samples as $sample) {
            if ($demoCustomer && $sample['customer_name'] === 'Priya Nair') {
                $sample['user_id'] = $demoCustomer->id;
            }
            Booking::create($sample);
        }
    }
}
