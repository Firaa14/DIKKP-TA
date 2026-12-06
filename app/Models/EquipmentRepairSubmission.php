<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentRepairSubmission extends Model
{
    public const DIVISION_SO = 'SO';

    public const DIVISION_CBM = 'CBM';

    /** @var array<int, string> */
    public const DIVISIONS = [
        self::DIVISION_SO,
        self::DIVISION_CBM,
    ];

    public const PROPOSED_NORMAL = 'Normal';

    public const PROPOSED_ABNORMAL = 'Abnormal';

    /** @var array<int, string> */
    public const PROPOSED_STATUSES = [
        self::PROPOSED_NORMAL,
        self::PROPOSED_ABNORMAL,
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_DECLINED = 'declined';

    protected $table = 'equipment_repair_submissions';

    protected $fillable = [
        'equipment_id',
        'plta_id',
        'submitted_by_name',
        'submitted_by_division',
        'target_division',
        'repair_comment',
        'repair_date',
        'initial_status',
        'proposed_status',
        'decision_status',
        'applied_wo_id',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'repair_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<Equipment, $this>
     */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    /**
     * @return BelongsTo<Plta, $this>
     */
    public function plta(): BelongsTo
    {
        return $this->belongsTo(Plta::class);
    }

    /**
     * @return BelongsTo<EquipmentWo, $this>
     */
    public function appliedWo(): BelongsTo
    {
        return $this->belongsTo(EquipmentWo::class, 'applied_wo_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @param  Builder<EquipmentRepairSubmission>  $query
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('decision_status', self::STATUS_PENDING);
    }

    public function isPending(): bool
    {
        return $this->decision_status === self::STATUS_PENDING;
    }
}
