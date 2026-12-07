<?php

namespace App\Http\Controllers;

use App\Models\CbmReminder;
use App\Services\CbmEquipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// alurnya satu arah: reviewer kirim pengingat, cbm balas "akan diperbarui" / "tidak perlu"
// balasan tidak mengubah data apa pun, data cbm tetap hanya berubah lewat upload data cbm
class CbmReminderController extends Controller
{
    private const PESAN = [
        'plta_id.required' => 'PLTA wajib dipilih.',
        'plta_id.exists' => 'PLTA yang dipilih tidak ditemukan.',
        'parameter.in' => 'Parameter CBM tidak valid.',
        'submitted_by_name.required' => 'Nama penginput wajib diisi.',
        'submitted_by_name.min' => 'Nama penginput minimal 2 karakter.',
        'submitted_by_division.required' => 'Bagian penginput wajib diisi.',
        'submitted_by_division.min' => 'Bagian penginput minimal 2 karakter.',
        'message.required' => 'Pesan wajib diisi.',
        'message.min' => 'Pesan minimal 5 karakter.',
        'decision.required' => 'Pilihan balasan wajib dipilih.',
        'decision.in' => 'Pilihan balasan tidak valid.',
        'reply_note.max' => 'Catatan balasan maksimal 500 karakter.',
    ];

    // reviewer (tanpa login) mengirim pengingat
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'plta_id' => ['required', 'integer', 'exists:pltas,id'],
            'parameter' => ['nullable', 'string', Rule::in(CbmReminder::parameterKeys())],
            'submitted_by_name' => ['required', 'string', 'min:2', 'max:100'],
            'submitted_by_division' => ['required', 'string', 'min:2', 'max:50'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ], self::PESAN);

        $parameter = $data['parameter'] ?? null;
        if ($parameter === '') {
            $parameter = null;
        }

        $reminder = DB::transaction(function () use ($data, $parameter) {
            // plta + parameter yang sama masih pending, jangan dobel
            $sudahAda = CbmReminder::query()
                ->where('plta_id', $data['plta_id'])
                ->when(
                    $parameter === null,
                    fn ($q) => $q->whereNull('parameter'),
                    fn ($q) => $q->where('parameter', $parameter)
                )
                ->pending()
                ->lockForUpdate()
                ->exists();

            if ($sudahAda) {
                return null;
            }

            return CbmReminder::create([
                'plta_id' => $data['plta_id'],
                'parameter' => $parameter,
                'submitted_by_name' => trim($data['submitted_by_name']),
                'submitted_by_division' => trim($data['submitted_by_division']),
                'message' => trim($data['message']),
                'decision_status' => CbmReminder::STATUS_PENDING,
            ]);
        });

        if ($reminder === null) {
            return response()->json([
                'message' => 'Pengingat untuk PLTA dan parameter ini masih menunggu balasan CBM.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengingat berhasil dikirim ke bagian CBM.',
        ], 201);
    }

    // inbox untuk cbm, satu thread per plta
    public function index(): View
    {
        $this->cekAkses();

        $reminders = CbmReminder::with(['plta', 'reviewer'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $counts = [
            'all' => $reminders->count(),
            'pending' => $reminders->where('decision_status', CbmReminder::STATUS_PENDING)->count(),
            'will_update' => $reminders->where('decision_status', CbmReminder::STATUS_WILL_UPDATE)->count(),
            'not_needed' => $reminders->where('decision_status', CbmReminder::STATUS_NOT_NEEDED)->count(),
        ];

        // thread yang masih ada pending di atas, sisanya urut pesan terbaru
        $threads = $reminders
            ->groupBy('plta_id')
            ->sortByDesc(fn ($group) => [
                $group->contains(fn ($r) => $r->isPending()) ? 1 : 0,
                $group->last()->created_at->timestamp,
            ]);

        return view('cbm-reminders.index', [
            'threads' => $threads,
            'counts' => $counts,
            'parameters' => CbmEquipmentService::PARAMETERS,
        ]);
    }

    // jumlah pending buat badge sidebar
    public function pendingCount(): JsonResponse
    {
        $this->cekAkses();

        return response()->json(['pending_count' => CbmReminder::pending()->count()]);
    }

    // cbm membalas, tidak menyentuh cbm_measurements
    public function reply(Request $request, CbmReminder $reminder): JsonResponse
    {
        $this->cekAkses();

        $data = $request->validate([
            'decision' => ['required', Rule::in(CbmReminder::REPLY_DECISIONS)],
            'reply_note' => ['nullable', 'string', 'max:500'],
        ], self::PESAN);

        $catatan = trim((string) ($data['reply_note'] ?? ''));

        $sudahDibalas = DB::transaction(function () use ($reminder, $data, $catatan) {
            $row = CbmReminder::query()->whereKey($reminder->id)->lockForUpdate()->firstOrFail();

            // sudah dibalas orang lain duluan
            if (! $row->isPending()) {
                return true;
            }

            $row->update([
                'decision_status' => $data['decision'],
                'reply_note' => $catatan === '' ? null : $catatan,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            return false;
        });

        if ($sudahDibalas) {
            return response()->json(['message' => 'Pengingat ini sudah dibalas sebelumnya.'], 409);
        }

        return response()->json([
            'success' => true,
            'message' => $data['decision'] === CbmReminder::STATUS_WILL_UPDATE
                ? 'Balasan terkirim: data CBM akan diperbarui.'
                : 'Balasan terkirim: pembaruan tidak diperlukan.',
        ]);
    }

    private function cekAkses(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->canAccessCbmWrite(),
            403,
            'Akses ditolak. Fitur ini hanya untuk CBM.'
        );
    }
}