<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReparAction extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_date',
        'location',
        'address',
        'max_items',
        'max_reparacteurs',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }

    /**
     * Get the items for this repar-action
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Scope to get upcoming events
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
                    ->where('event_date', '>=', now())
                    ->orderBy('event_date', 'asc');
    }

    /**
     * Scope to get past events
     */
    public function scopePast($query)
    {
        return $query->where('status', 'completed')
                    ->orWhere('event_date', '<', now())
                    ->orderBy('event_date', 'desc');
    }
}
