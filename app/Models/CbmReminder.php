<?php

namespace App\Models;

use App\Services\CbmEquipmentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbmReminder extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_WILL_UPDATE = 'will_update';
    public const STATUS_NOT_NEEDED = 'not_needed';

    // pilihan balasan yang boleh dipakai cbm
    public const REPLY_DECISIONS = [
        self::STATUS_WILL_UPDATE,
        self::STATUS_NOT_NEEDED,
    ];

    protected $fillable = [
        'plta_id',
        'parameter',
        'submitted_by_name',
        'submitted_by_division',
        'message',
        'decision_status',
        'reply_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public static function parameterKeys(): array
    {
        return array_keys(CbmEquipmentService::PARAMETERS);
    }

    public function plta(): BelongsTo
    {
        return $this->belongsTo(Plta::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('decision_status', self::STATUS_PENDING);
    }

    public function isPending(): bool
    {
        return $this->decision_status === self::STATUS_PENDING;
    }
}