<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@saffronsage.com'],
            [
                'name' => 'Admin Manager',
                'role' => 'admin',
                'phone' => '+1 (415) 555-0100',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@saffronsage.com'],
            [
                'name' => 'Priya Nair',
                'role' => 'customer',
                'phone' => '+1 (206) 555-0127',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if (Booking::count() === 0) {
            $this->call(BookingSeeder::class);
        } else {
            Booking::where('customer_email', 'priya.nair@example.com')
                ->whereNull('user_id')
                ->update(['user_id' => $customer->id]);
        }
    }
}
