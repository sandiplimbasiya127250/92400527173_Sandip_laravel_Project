<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    public const EVENT_TYPES = [
        'Wedding',
        'Corporate Event',
        'Birthday Party',
        'Anniversary',
        'Engagement',
        'Private Dinner',
        'Conference & Seminar',
        'Holiday Gala',
        'Other',
    ];

    public const MENU_PACKAGES = [
        'Silver Buffet' => [
            'per_guest' => 35.00,
            'description' => '2 starters, 2 mains, 2 sides, dessert station, and soft beverages.',
        ],
        'Gold Plated Dinner' => [
            'per_guest' => 55.00,
            'description' => '3-course plated service with artisan bread, chef mains, and table staff.',
        ],
        'Platinum Royal Gala' => [
            'per_guest' => 85.00,
            'description' => '5-course gourmet tasting, live carving & dessert bar, full service crew.',
        ],
        'Executive Corporate Lunch' => [
            'per_guest' => 28.00,
            'description' => 'Individually labeled gourmet bowls, wraps, salads, coffee & refreshments.',
        ],
        'Vegetarian Heritage Feast' => [
            'per_guest' => 42.00,
            'description' => 'Seasonal farm-to-table vegetarian & vegan buffet with signature sweets.',
        ],
        'Cocktail & Canapes' => [
            'per_guest' => 48.00,
            'description' => '8 passed hors d\'oeuvres, charcuterie display, and mocktail bar setup.',
        ],
    ];

    public const STATUSES = [
        'pending' => [
            'label' => 'Pending',
            'badge' => 'badge-pending',
        ],
        'confirmed' => [
            'label' => 'Confirmed',
            'badge' => 'badge-confirmed',
        ],
        'in_progress' => [
            'label' => 'In Progress',
            'badge' => 'badge-in-progress',
        ],
        'completed' => [
            'label' => 'Completed',
            'badge' => 'badge-completed',
        ],
        'cancelled' => [
            'label' => 'Cancelled',
            'badge' => 'badge-cancelled',
        ],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'booking_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'event_type',
        'event_date',
        'venue',
        'guest_count',
        'menu_package',
        'estimated_cost',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'event_date' => 'date',
        'guest_count' => 'integer',
        'estimated_cost' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            if (empty($booking->booking_code)) {
                $booking->booking_code = static::generateBookingCode();
            }
        });
    }

    public static function generateBookingCode(): string
    {
        do {
            $code = 'CAT-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if ($status !== null && $status !== '' && array_key_exists($status, self::STATUSES)) {
            $query->where('status', $status);
        }

        return $query;
    }

    public function scopeFilterEventDate(
        Builder $query,
        ?string $eventDate = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ): Builder {
        if ($eventDate !== null && $eventDate !== '') {
            $query->whereDate('event_date', $eventDate);

            return $query;
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $query->whereDate('event_date', '>=', $dateFrom);
        }

        if ($dateTo !== null && $dateTo !== '') {
            $query->whereDate('event_date', '<=', $dateTo);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($term): void {
            $like = '%' . $term . '%';
            $sub->where('booking_code', 'like', $like)
                ->orWhere('customer_name', 'like', $like)
                ->orWhere('customer_email', 'like', $like)
                ->orWhere('customer_phone', 'like', $like)
                ->orWhere('venue', 'like', $like)
                ->orWhere('event_type', 'like', $like)
                ->orWhere('menu_package', 'like', $like);
        });
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return self::STATUSES[$this->status]['badge'] ?? 'badge-pending';
    }

    public function getPerGuestRateAttribute(): ?float
    {
        if ($this->guest_count > 0) {
            return round((float) $this->estimated_cost / $this->guest_count, 2);
        }

        return null;
    }
}
