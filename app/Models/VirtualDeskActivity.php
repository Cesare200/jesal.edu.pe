<?php

namespace App\Models;

use App\VirtualDeskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VirtualDeskActivity extends Model
{
    protected $fillable = [
        'virtual_desk_request_id',
        'user_id',
        'action',
        'from_status',
        'to_status',
        'from_area',
        'to_area',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => VirtualDeskStatus::class,
            'to_status' => VirtualDeskStatus::class,
        ];
    }

    public function deskRequest(): BelongsTo
    {
        return $this->belongsTo(VirtualDeskRequest::class, 'virtual_desk_request_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
