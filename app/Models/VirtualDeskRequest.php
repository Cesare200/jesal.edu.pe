<?php

namespace App\Models;

use App\VirtualDeskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VirtualDeskRequest extends Model
{
    protected $fillable = [
        'code',
        'full_name',
        'email',
        'phone',
        'subject',
        'description',
        'document_path',
        'status',
        'assigned_area',
        'assigned_to',
        'internal_notes',
        'received_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => VirtualDeskStatus::class,
            'received_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(VirtualDeskActivity::class)->oldest();
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
