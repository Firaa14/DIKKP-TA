<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentRepairSubmission;
use App\Models\EquipmentWo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RepairSubmissionController extends Controller
{
    /** @var array<string, array<string, string>> */
    private const MESSAGES = [
        'id' => [
            'submitted_by_name.required' => 'Nama penginput wajib diisi.',
            'submitted_by_name.min' => 'Nama penginput minimal 2 karakter.',
            'target_division.required' => 'Bagian tujuan pengajuan wajib dipilih.',
            'target_division.in' => 'Bagian tujuan harus SO atau CBM.',
            'submitted_by_division.required' => 'Bagian penginput wajib dipilih.',
            'submitted_by_division.in' => 'Bagian penginput harus SO atau CBM.',
            'repair_comment.required' => 'Deskripsi perbaikan wajib diisi.',
            'repair_comment.min' => 'Deskripsi perbaikan minimal 5 karakter.',
            'repair_date.required' => 'Tanggal perbaikan wajib diisi.',
            'repair_date.date' => 'Format tanggal perbaikan tidak valid.',
            'proposed_status.required' => 'Status yang diajukan wajib dipilih.',
            'proposed_status.in' => 'Status yang diajukan harus Normal atau Abnormal.',
            'only_abnormal' => 'Pengajuan perbaikan hanya dapat dibuat untuk equipment dengan status Abnormal.',
            'duplicate_pending' => 'Equipment ini masih memiliki pengajuan perbaikan yang menunggu keputusan SO.',
            'store_success' => 'Pengajuan berhasil dikirim ke bagian :division dan menunggu verifikasi SO.',
            'already_processed' => 'Pengajuan ini sudah diproses sebelumnya (:status).',
            'approve_success' => 'Pengajuan disetujui. Status dan detail equipment berhasil diperbarui.',
            'decline_success' => 'Pengajuan ditolak. Kondisi equipment pada database utama tetap dipertahankan.',
            'forbidden' => 'Akses ditolak. Fitur ini hanya tersedia untuk SO.',
        ],
        'en' => [
            'submitted_by_name.required' => 'Submitter name is required.',
            'submitted_by_name.min' => 'Submitter name must be at least 2 characters.',
            'target_division.required' => 'Recipient department is required.',
            'target_division.in' => 'Recipient department must be SO or CBM.',
            'submitted_by_division.required' => 'Submitting department is required.',
            'submitted_by_division.in' => 'Submitting department must be SO or CBM.',
            'repair_comment.required' => 'Repair description is required.',
            'repair_comment.min' => 'Repair description must be at least 5 characters.',
            'repair_date.required' => 'Repair date is required.',
            'repair_date.date' => 'Repair date format is invalid.',
            'proposed_status.required' => 'Proposed status is required.',
            'proposed_status.in' => 'Proposed status must be Normal or Abnormal.',
            'only_abnormal' => 'Repair submissions can only be created for equipment with Abnormal status.',
            'duplicate_pending' => 'This equipment still has a pending repair submission awaiting SO decision.',
            'store_success' => 'Submission sent successfully to :division and awaiting SO verification.',
            'already_processed' => 'This submission has already been processed (:status).',
            'approve_success' => 'Submission approved. Equipment status and details have been updated.',
            'decline_success' => 'Submission declined. Primary equipment data remains unchanged.',
            'forbidden' => 'Access denied. This feature is only available for SO.',
        ],
    ];

    /**
     * Simpan pengajuan perbaikan dari Reviewer (tanpa login).
     * Tidak mengubah data utama equipment maupun equipment_wo.
     */
    public function store(Request $request, string $assetnum): JsonResponse
    {
        $locale = $this->resolveLocale($request);

        $validated = $request->validate([
            'submitted_by_name' => ['required', 'string', 'min:2', 'max:100'],
            'target_division' => ['required', Rule::in(EquipmentRepairSubmission::DIVISIONS)],
            'submitted_by_division' => ['required', Rule::in(EquipmentRepairSubmission::DIVISIONS)],
            'repair_comment' => ['required', 'string', 'min:5', 'max:3000'],
            'repair_date' => ['required', 'date'],
            'proposed_status' => ['required', Rule::in(EquipmentRepairSubmission::PROPOSED_STATUSES)],
        ], [
            'submitted_by_name.required' => $this->msg($locale, 'submitted_by_name.required'),
            'submitted_by_name.min' => $this->msg($locale, 'submitted_by_name.min'),
            'target_division.required' => $this->msg($locale, 'target_division.required'),
            'target_division.in' => $this->msg($locale, 'target_division.in'),
            'submitted_by_division.required' => $this->msg($locale, 'submitted_by_division.required'),
            'submitted_by_division.in' => $this->msg($locale, 'submitted_by_division.in'),
            'repair_comment.required' => $this->msg($locale, 'repair_comment.required'),
            'repair_comment.min' => $this->msg($locale, 'repair_comment.min'),
            'repair_date.required' => $this->msg($locale, 'repair_date.required'),
            'repair_date.date' => $this->msg($locale, 'repair_date.date'),
            'proposed_status.required' => $this->msg($locale, 'proposed_status.required'),
            'proposed_status.in' => $this->msg($locale, 'proposed_status.in'),
        ]);

        $equipment = Equipment::with(['plta', 'wos'])
            ->byAssetnum($assetnum)
            ->firstOrFail();

        if ($equipment->status_operasi !== 'Abnormal') {
            return response()->json([
                'message' => $this->msg($locale, 'only_abnormal'),
            ], 422);
        }

        $result = DB::transaction(function () use ($equipment, $validated): array {
            $hasPending = EquipmentRepairSubmission::query()
                ->where('equipment_id', $equipment->id)
                ->pending()
                ->lockForUpdate()
                ->exists();

            if ($hasPending) {
                return ['conflict' => true, 'submission' => null];
            }

            $submission = EquipmentRepairSubmission::create([
                'equipment_id' => $equipment->id,
                'plta_id' => $equipment->plta_id,
                'submitted_by_name' => trim($validated['submitted_by_name']),
                'submitted_by_division' => $validated['submitted_by_division'],
                'target_division' => $validated['target_division'],
                'repair_comment' => trim($validated['repair_comment']),
                'repair_date' => $validated['repair_date'],
                'initial_status' => $equipment->status_operasi,
                'proposed_status' => $validated['proposed_status'],
                'decision_status' => EquipmentRepairSubmission::STATUS_PENDING,
            ]);

            return ['conflict' => false, 'submission' => $submission];
        });

        if ($result['conflict']) {
            return response()->json([
                'message' => $this->msg($locale, 'duplicate_pending'),
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => $this->msg($locale, 'store_success', ['division' => $validated['target_division']]),
            'submission' => [
                'id' => $result['submission']->id,
                'assetnum' => $equipment->assetnum,
                'decision_status' => $result['submission']->decision_status,
            ],
        ], 201);
    }

    /**
     * Halaman room chat / inbox pengajuan perbaikan untuk SO.
     */
    public function index(Request $request): View
    {
        $this->authorizeSo($request);

        $submissions = EquipmentRepairSubmission::with(['equipment.wos', 'plta', 'reviewer'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $counts = [
            'pending' => $submissions->where('decision_status', EquipmentRepairSubmission::STATUS_PENDING)->count(),
            'approved' => $submissions->where('decision_status', EquipmentRepairSubmission::STATUS_APPROVED)->count(),
            'declined' => $submissions->where('decision_status', EquipmentRepairSubmission::STATUS_DECLINED)->count(),
            'all' => $submissions->count(),
        ];

        $threads = $submissions
            ->groupBy('equipment_id')
            ->map(function ($group): array {
                $first = $group->first();
                $last = $group->last();
                $equipment = $last->equipment;
                $plta = $last->plta;
                $pendingCount = $group->where('decision_status', EquipmentRepairSubmission::STATUS_PENDING)->count();
                $tz = config('app.timezone', 'Asia/Jakarta');

                return [
                    'equipment_id' => $first->equipment_id,
                    'assetnum' => $equipment?->assetnum ?? '—',
                    'equipment_name' => $equipment?->equipment ?? '—',
                    'unit' => $equipment?->unit ?? '—',
                    'system' => $equipment?->system ?? '—',
                    'plta_name' => $plta?->nama_plta ?? '—',
                    'plta_slug' => $plta?->slug ?? '',
                    'current_status' => $equipment?->status_operasi ?? 'Normal',
                    'pending_count' => $pendingCount,
                    'has_pending' => $pendingCount > 0,
                    'latest_timestamp' => $last->created_at?->timestamp ?? 0,
                    'latest_at_iso' => $last->created_at?->copy()->timezone($tz)->toIso8601String(),
                    'latest_time_label' => $last->created_at?->copy()->timezone($tz)->format('d M Y H:i') ?? '—',
                    'latest_sender' => $last->submitted_by_name,
                    'latest_target' => $last->target_division,
                    'latest_comment' => $last->repair_comment,
                    'latest_decision' => $last->decision_status,
                    'messages' => $group->map(fn (EquipmentRepairSubmission $sub) => $this->serializeSubmission($sub))->values()->all(),
                ];
            })
            ->sort(function (array $a, array $b): int {
                if ($a['has_pending'] !== $b['has_pending']) {
                    return $a['has_pending'] ? -1 : 1;
                }

                return $b['latest_timestamp'] <=> $a['latest_timestamp'];
            })
            ->values()
            ->all();

        return view('repair-submissions.index', compact('threads', 'counts'));
    }

    /**
     * Jumlah pengajuan pending untuk polling indikator dot merah di header SO.
     */
    public function pendingCount(Request $request): JsonResponse
    {
        $this->authorizeSo($request);

        return response()->json([
            'pending_count' => EquipmentRepairSubmission::pending()->count(),
        ]);
    }

    /**
     * Setujui pengajuan: perbarui status_manual, description, dan report_date di database utama.
     */
    public function approve(Request $request, EquipmentRepairSubmission $submission): JsonResponse
    {
        $this->authorizeSo($request);
        $locale = $this->resolveLocale($request);

        $tz = config('app.timezone', 'Asia/Jakarta');

        $result = DB::transaction(function () use ($submission, $tz): array {
            $locked = EquipmentRepairSubmission::query()
                ->whereKey($submission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $locked->isPending()) {
                return ['already_processed' => true, 'submission' => $locked];
            }

            $equipment = Equipment::with('wos')->findOrFail($locked->equipment_id);
            $statusManual = $locked->proposed_status === EquipmentRepairSubmission::PROPOSED_NORMAL
                ? 'normal'
                : 'abnormal';

            // Konsisten dengan EquipmentController::updateStatus(): seluruh WO di equipment ikut di-override
            $equipment->wos()->update(['status_manual' => $statusManual]);

            $reportDate = ($locked->created_at ?? now())->copy()->timezone($tz)->startOfDay();
            $latestWo = $equipment->wos()
                ->orderByDesc('uploaded_at')
                ->orderByDesc('id')
                ->first();

            $appliedWoId = null;

            if ($latestWo !== null) {
                $newDescription = $this->resolveUniqueWoDescription(
                    $equipment,
                    $latestWo,
                    $locked->repair_comment,
                    $locked->id
                );

                $referenceUploadDate = ($latestWo->uploaded_at ?? $locked->created_at ?? now())
                    ->copy()
                    ->timezone($tz)
                    ->startOfDay();

                $durasiHari = (int) abs($reportDate->diffInDays($referenceUploadDate, true));

                $latestWo->update([
                    'description' => $newDescription,
                    'report_date' => $reportDate->toDateString(),
                    'durasi_hari' => $durasiHari,
                ]);

                $appliedWoId = $latestWo->id;
            } else {
                $createdWo = EquipmentWo::create([
                    'equipment_id' => $equipment->id,
                    'description' => $locked->repair_comment,
                    'status_manual' => $statusManual,
                    'report_date' => $reportDate->toDateString(),
                    'durasi_hari' => 0,
                    'uploaded_at' => $locked->created_at ?? now(),
                ]);

                $appliedWoId = $createdWo->id;
            }

            $locked->update([
                'decision_status' => EquipmentRepairSubmission::STATUS_APPROVED,
                'applied_wo_id' => $appliedWoId,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $locked->refresh()->load(['equipment.wos', 'plta', 'reviewer']);

            return ['already_processed' => false, 'submission' => $locked];
        });

        if ($result['already_processed']) {
            return response()->json([
                'error' => $this->msg($locale, 'already_processed', [
                    'status' => ucfirst($result['submission']->decision_status),
                ]),
            ], 409);
        }

        $updated = $result['submission'];

        return response()->json([
            'success' => true,
            'message' => $this->msg($locale, 'approve_success'),
            'submission' => $this->serializeSubmission($updated),
            'equipment_current_status' => $updated->equipment?->status_operasi ?? $updated->proposed_status,
            'pending_count' => EquipmentRepairSubmission::pending()->count(),
        ]);
    }

    /**
     * Tolak pengajuan: data utama equipment tidak diubah, riwayat tetap tersimpan.
     */
    public function decline(Request $request, EquipmentRepairSubmission $submission): JsonResponse
    {
        $this->authorizeSo($request);
        $locale = $this->resolveLocale($request);

        $result = DB::transaction(function () use ($submission): array {
            $locked = EquipmentRepairSubmission::query()
                ->whereKey($submission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $locked->isPending()) {
                return ['already_processed' => true, 'submission' => $locked];
            }

            $locked->update([
                'decision_status' => EquipmentRepairSubmission::STATUS_DECLINED,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            $locked->refresh()->load(['equipment.wos', 'plta', 'reviewer']);

            return ['already_processed' => false, 'submission' => $locked];
        });

        if ($result['already_processed']) {
            return response()->json([
                'error' => $this->msg($locale, 'already_processed', [
                    'status' => ucfirst($result['submission']->decision_status),
                ]),
            ], 409);
        }

        $updated = $result['submission'];

        return response()->json([
            'success' => true,
            'message' => $this->msg($locale, 'decline_success'),
            'submission' => $this->serializeSubmission($updated),
            'equipment_current_status' => $updated->equipment?->status_operasi ?? $updated->initial_status,
            'pending_count' => EquipmentRepairSubmission::pending()->count(),
        ]);
    }

    private function authorizeSo(Request $request): void
    {
        $locale = $this->resolveLocale($request);

        abort_unless(
            auth()->check() && auth()->user()->canEditEquipmentStatus(),
            403,
            $this->msg($locale, 'forbidden')
        );
    }

    private function resolveLocale(Request $request): string
    {
        $header = strtolower((string) $request->header('X-App-Locale', ''));

        return in_array($header, ['id', 'en'], true) ? $header : 'id';
    }

    /**
     * @param  array<string, string>  $replace
     */
    private function msg(string $locale, string $key, array $replace = []): string
    {
        $text = self::MESSAGES[$locale][$key] ?? self::MESSAGES['id'][$key] ?? $key;

        foreach ($replace as $k => $v) {
            $text = str_replace(':' . $k, $v, $text);
        }

        return $text;
    }

    private function resolveUniqueWoDescription(
        Equipment $equipment,
        EquipmentWo $targetWo,
        string $desiredDescription,
        int $submissionId
    ): string {
        $desiredPrefix = mb_substr($desiredDescription, 0, 191);

        $hasCollision = $equipment->wos->contains(function (EquipmentWo $wo) use ($targetWo, $desiredPrefix): bool {
            return $wo->id !== $targetWo->id
                && (string) $wo->no_wo === (string) $targetWo->no_wo
                && (string) $wo->worktype === (string) $targetWo->worktype
                && mb_substr((string) $wo->description, 0, 191) === $desiredPrefix;
        });

        if (! $hasCollision) {
            return $desiredDescription;
        }

        return "[Pengajuan #{$submissionId}] " . $desiredDescription;
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeSubmission(EquipmentRepairSubmission $sub): array
    {
        $tz = config('app.timezone', 'Asia/Jakarta');

        return [
            'id' => $sub->id,
            'equipment_id' => $sub->equipment_id,
            'assetnum' => $sub->equipment?->assetnum ?? '—',
            'equipment_name' => $sub->equipment?->equipment ?? '—',
            'plta_name' => $sub->plta?->nama_plta ?? '—',
            'submitted_by_name' => $sub->submitted_by_name,
            'submitted_by_division' => $sub->submitted_by_division,
            'target_division' => $sub->target_division,
            'repair_comment' => $sub->repair_comment,
            'repair_date' => $sub->repair_date?->format('d M Y') ?? '—',
            'repair_date_iso' => $sub->repair_date?->format('Y-m-d'),
            'initial_status' => $sub->initial_status,
            'proposed_status' => $sub->proposed_status,
            'decision_status' => $sub->decision_status,
            'submitted_at' => $sub->created_at?->copy()->timezone($tz)->format('d M Y, H:i') . ' WIB',
            'submitted_at_iso' => $sub->created_at?->copy()->timezone($tz)->toIso8601String(),
            'reviewed_at' => $sub->reviewed_at?->copy()->timezone($tz)->format('d M Y, H:i') . ' WIB',
            'reviewed_at_iso' => $sub->reviewed_at?->copy()->timezone($tz)->toIso8601String(),
            'reviewer_email' => $sub->reviewer?->email,
            'approve_url' => route('repair-submissions.approve', $sub->id),
            'decline_url' => route('repair-submissions.decline', $sub->id),
        ];
    }
}
