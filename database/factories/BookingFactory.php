<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $packageName = $this->faker->randomElement(array_keys(Booking::MENU_PACKAGES));
        $perGuest = Booking::MENU_PACKAGES[$packageName]['per_guest'];
        $guestCount = $this->faker->numberBetween(25, 350);

        return [
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->safeEmail(),
            'customer_phone' => $this->faker->numerify('+1 (###) ###-####'),
            'event_type' => $this->faker->randomElement(Booking::EVENT_TYPES),
            'event_date' => now()->addDays($this->faker->numberBetween(2, 90))->format('Y-m-d'),
            'venue' => $this->faker->company() . ' Banquet Hall',
            'guest_count' => $guestCount,
            'menu_package' => $packageName,
            'estimated_cost' => round($guestCount * $perGuest, 2),
            'status' => $this->faker->randomElement(array_keys(Booking::STATUSES)),
            'notes' => $this->faker->optional(0.6)->sentence(),
        ];
    }
}
