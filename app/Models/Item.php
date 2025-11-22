<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'client_name',
        'client_email',
        'client_phone',
        'photos',
        'status',
        'is_approved',
        'approved_at',
        'assigned_to',
        'repar_action_id',
        'repair_notes',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Get the category of this item
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the user assigned to this item
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the repar-action event for this item
     */
    public function reparAction(): BelongsTo
    {
        return $this->belongsTo(ReparAction::class);
    }

    /**
     * Scope to get pending items
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get approved items
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}
