<?php

namespace Tests\Feature;

use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingManagementTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Maya Lin',
            'customer_email' => 'maya.lin@example.com',
            'customer_phone' => '+1 (415) 555-0199',
            'event_type' => 'Wedding',
            'event_date' => now()->addDays(15)->format('Y-m-d'),
            'venue' => 'Botanical Glasshouse',
            'guest_count' => 150,
            'menu_package' => 'Gold Plated Dinner',
            'estimated_cost' => 8250.00,
            'status' => 'confirmed',
            'notes' => 'Include 10 gluten-free entrees.',
        ], $overrides);
    }

    public function test_user_side_can_add_lookup_view_update_and_delete_a_booking(): void
    {
        $eventDate = now()->addDays(10)->format('Y-m-d');

        $createResponse = $this->post(route('user.bookings.store'), [
            'customer_name' => 'Rohan Mehta',
            'customer_email' => 'rohan.mehta@example.com',
            'customer_phone' => '+1 (415) 555-0180',
            'event_type' => 'Wedding',
            'event_date' => $eventDate,
            'venue' => 'Emerald Terrace',
            'guest_count' => 100,
            'menu_package' => 'Silver Buffet',
            'estimated_cost' => 1.00, // Server computes 100 * 35.00 = 3500.00
            'status' => 'confirmed',  // Server forces pending
            'notes' => 'Vegetarian starters preferred.',
        ]);

        $booking = Booking::firstOrFail();
        $this->assertSame('pending', $booking->status);
        $this->assertSame('3500.00', (string) $booking->estimated_cost);
        $createResponse->assertRedirect(route('user.bookings.show', $booking));

        // Lookup by booking code on User Side
        $this->get(route('user.index', ['lookup' => $booking->booking_code]))
            ->assertStatus(200)
            ->assertSee($booking->booking_code)
            ->assertSee('Emerald Terrace');

        // View booking on User Side
        $this->get(route('user.bookings.show', $booking))
            ->assertStatus(200)
            ->assertSee('Rohan Mehta')
            ->assertSee('$3,500.00');

        // Edit & update booking on User Side
        $this->get(route('user.bookings.edit', $booking))->assertStatus(200);
        $this->put(route('user.bookings.update', $booking), [
            'customer_name' => 'Rohan Mehta',
            'customer_email' => 'rohan.mehta@example.com',
            'customer_phone' => '+1 (415) 555-0180',
            'event_type' => 'Wedding',
            'event_date' => $eventDate,
            'venue' => 'Emerald Grand Hall',
            'guest_count' => 120,
            'menu_package' => 'Silver Buffet',
            'notes' => 'Updated guest count.',
        ])->assertRedirect(route('user.bookings.show', $booking));

        $booking->refresh();
        $this->assertSame(120, $booking->guest_count);
        $this->assertSame('4200.00', (string) $booking->estimated_cost);

        // Delete booking on User Side
        $this->delete(route('user.bookings.destroy', $booking))
            ->assertRedirect(route('user.index'));
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }

    public function test_admin_side_can_create_view_update_and_delete_a_booking(): void
    {
        $this->get(route('admin.bookings.index'))->assertStatus(200);
        $this->get(route('admin.bookings.create'))->assertStatus(200);

        $createResponse = $this->post(route('admin.bookings.store'), $this->validPayload());
        $booking = Booking::firstOrFail();
        $this->assertStringStartsWith('CAT-', $booking->booking_code);
        $createResponse->assertRedirect(route('admin.bookings.show', $booking));

        $this->get(route('admin.bookings.show', $booking))
            ->assertStatus(200)
            ->assertSee('Maya Lin')
            ->assertSee('Botanical Glasshouse');

        $this->get(route('admin.bookings.edit', $booking))
            ->assertStatus(200)
            ->assertSee('Maya Lin');

        $updatedDate = now()->addDays(20)->format('Y-m-d');
        $this->put(route('admin.bookings.update', $booking), $this->validPayload([
            'customer_name' => 'Maya Lin-Chen',
            'event_date' => $updatedDate,
            'guest_count' => 180,
            'estimated_cost' => 9900.00,
            'status' => 'in_progress',
        ]))->assertRedirect(route('admin.bookings.show', $booking));

        $booking->refresh();
        $this->assertSame('Maya Lin-Chen', $booking->customer_name);
        $this->assertSame(180, $booking->guest_count);
        $this->assertSame('in_progress', $booking->status);

        $this->patch(route('admin.bookings.status', $booking), ['status' => 'completed'])
            ->assertRedirect();
        $this->assertSame('completed', $booking->fresh()->status);

        $this->delete(route('admin.bookings.destroy', $booking))
            ->assertRedirect(route('admin.bookings.index'));
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }

    public function test_it_validates_event_dates_and_guest_counts(): void
    {
        $yesterday = now()->subDay()->format('Y-m-d');

        $this->from(route('user.index'))
            ->post(route('user.bookings.store'), $this->validPayload(['event_date' => $yesterday]))
            ->assertSessionHasErrors(['event_date']);

        foreach ([0, -10, 10001, 'abc'] as $invalidGuests) {
            $this->from(route('admin.bookings.create'))
                ->post(route('admin.bookings.store'), $this->validPayload(['guest_count' => $invalidGuests]))
                ->assertSessionHasErrors(['guest_count']);
        }

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_update_allows_unchanged_past_date_but_rejects_changing_to_past_date(): void
    {
        $pastDate = now()->subDays(5)->format('Y-m-d');
        $booking = Booking::factory()->create([
            'event_date' => $pastDate,
            'status' => 'confirmed',
        ]);

        $this->put(route('admin.bookings.update', $booking), $this->validPayload([
            'event_date' => $pastDate,
            'status' => 'completed',
        ]))->assertRedirect(route('admin.bookings.show', $booking));

        $this->assertSame('completed', $booking->fresh()->status);

        $this->put(route('admin.bookings.update', $booking), $this->validPayload([
            'event_date' => now()->subDays(2)->format('Y-m-d'),
            'status' => 'completed',
        ]))->assertSessionHasErrors(['event_date']);
    }

    public function test_admin_bookings_can_be_filtered_by_event_date_and_status(): void
    {
        $dateA = now()->addDays(5)->format('Y-m-d');
        $dateB = now()->addDays(12)->format('Y-m-d');

        Booking::factory()->create([
            'customer_name' => 'Alpha Pending',
            'event_date' => $dateA,
            'status' => 'pending',
        ]);
        Booking::factory()->create([
            'customer_name' => 'Beta Confirmed',
            'event_date' => $dateA,
            'status' => 'confirmed',
        ]);
        Booking::factory()->create([
            'customer_name' => 'Gamma Confirmed Later',
            'event_date' => $dateB,
            'status' => 'confirmed',
        ]);

        $this->get(route('admin.bookings.index', ['event_date' => $dateA]))
            ->assertStatus(200)
            ->assertSee('Alpha Pending')
            ->assertSee('Beta Confirmed')
            ->assertDontSee('Gamma Confirmed Later');

        $this->get(route('admin.bookings.index', ['status' => 'confirmed']))
            ->assertStatus(200)
            ->assertSee('Beta Confirmed')
            ->assertSee('Gamma Confirmed Later')
            ->assertDontSee('Alpha Pending');

        $this->get(route('admin.bookings.index', ['event_date' => $dateA, 'status' => 'pending']))
            ->assertStatus(200)
            ->assertSee('Alpha Pending')
            ->assertDontSee('Beta Confirmed')
            ->assertDontSee('Gamma Confirmed Later');
    }
}
