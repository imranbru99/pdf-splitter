<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company', 'source', 'status', 'score',
        'estimated_value', 'assigned_to', 'next_follow_up', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'estimated_value' => 'decimal:2',
            'next_follow_up' => 'datetime',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function estimates(): HasMany
    {
        return $this->hasMany(Estimate::class);
    }
}
