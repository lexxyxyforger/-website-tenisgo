<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Court extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'price_per_hour',
        'image',
        'image_url',
        'description',
        'location',
        'rating',
        'is_active',
        'open_time',
        'close_time',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_hour' => 'decimal:2',
        'rating' => 'decimal:1',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->attributes['image_url'] ?? null) {
            return $this->attributes['image_url'];
        }
        if ($this->image && file_exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }
        return 'https://placehold.co/400x240/1E293B/334155?text=Court';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price_per_hour, 0, ',', '.');
    }

    /**
     * Generate all hourly time slots based on court open/close hours
     */
    public function allSlots(): array
    {
        $open  = (int) substr($this->open_time  ?? '08:00', 0, 2);
        $close = (int) substr($this->close_time ?? '22:00', 0, 2);
        $slots = [];
        for ($h = $open; $h < $close; $h++) {
            $slots[] = [
                'start' => sprintf('%02d:00', $h),
                'end'   => sprintf('%02d:00', $h + 1),
            ];
        }
        return $slots;
    }

    /**
     * Get booked slots for a given date
     */
    public function bookedSlots(string $date): array
    {
        return $this->bookings()
            ->where('date', $date)
            ->whereIn('status', ['pending', 'paid'])
            ->get(['start_time', 'end_time'])
            ->map(fn($b) => [
                'start' => substr($b->start_time, 0, 5),
                'end'   => substr($b->end_time, 0, 5),
            ])
            ->toArray();
    }
}
