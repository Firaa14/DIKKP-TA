<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'plta_id',
        'unit',
        'system',
        'equipment',
        'kks',
        'assetnum',
    ];

    /**
     * @return BelongsTo<Plta, $this>
     */
    public function plta(): BelongsTo
    {
        return $this->belongsTo(Plta::class);
    }

    /**
     * @return HasMany<EquipmentWo, $this>
     */
    public function wos(): HasMany
    {
        return $this->hasMany(EquipmentWo::class)
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id');
    }

    /**
     * @return HasMany<EquipmentRepairSubmission, $this>
     */
    public function repairSubmissions(): HasMany
    {
        return $this->hasMany(EquipmentRepairSubmission::class)->orderByDesc('created_at');
    }

    /**
     * Hitung status operasi yang ditampilkan berdasarkan batch upload terbaru:
     * 1. status_manual pada kelompok WO terbaru (override manual SO atau hasil Approval)
     *    Nilai yang valid: 'normal', 'abnormal', 'not_ready'
     * 2. status_otomatis pada kelompok WO terbaru dari Excel (normal / abnormal)
     * 3. Default: Normal
     *
     * WO lama dari batch upload sebelumnya tidak mengesampingkan data operasional terbaru.
     *
     * @return 'Normal'|'Abnormal'|'Not Ready'
     */
    public function getStatusOperasiAttribute(): string
    {
        $wos = $this->relationLoaded('wos') ? $this->getRelation('wos') : $this->wos;

        if ($wos->isEmpty()) {
            return 'Normal';
        }

        $sortedWos = $wos->sortByDesc(
            fn (EquipmentWo $wo): string => sprintf(
                '%012d-%012d',
                $wo->uploaded_at?->timestamp ?? 0,
                $wo->id ?? 0
            )
        )->values();

        $latestUploadedAt = $sortedWos
            ->first(fn (EquipmentWo $wo): bool => $wo->uploaded_at !== null)
            ?->uploaded_at;

        $latestWos = $latestUploadedAt !== null
            ? $sortedWos->filter(
                fn (EquipmentWo $wo): bool => $wo->uploaded_at !== null && $wo->uploaded_at->equalTo($latestUploadedAt)
            )
            : $sortedWos;

        /** Cek apakah ada status_manual yang aktif pada batch WO terbaru. */
        $manualWo = $latestWos->first(fn (EquipmentWo $wo): bool => $wo->status_manual !== null);

        if ($manualWo !== null) {
            return match ($manualWo->status_manual) {
                'normal' => 'Normal',
                'abnormal' => 'Abnormal',
                'not_ready' => 'Not Ready',
                default => 'Normal',
            };
        }

        /** Fallback ke status otomatis dari data upload Excel terbaru. */
        if ($latestWos->contains(fn (EquipmentWo $wo): bool => $wo->status_otomatis === 'abnormal')) {
            return 'Abnormal';
        }

        return 'Normal';
    }

    /**
     * Scope: cari berdasarkan ASSETNUM (exact, case-insensitive DB level).
     *
     * @param  Builder<Equipment>  $query
     */
    public function scopeByAssetnum(Builder $query, string $assetnum): Builder
    {
        return $query->where('assetnum', $assetnum);
    }
}
