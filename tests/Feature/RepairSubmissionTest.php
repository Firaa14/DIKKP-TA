<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\EquipmentRepairSubmission;
use App\Models\EquipmentWo;
use App\Models\Plta;
use App\Models\User;
use App\Services\ExcelUploadService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RepairSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function seedPltaWithEquipment(string $statusOtomatis = 'abnormal', string $assetnum = 'BSGR010001'): array
    {
        $plta = Plta::create([
            'nama_plta' => 'PLTA Sengguruh',
            'kode_prefix' => 'BSGR',
            'slug' => 'sengguruh',
            'location' => 'Malang',
            'capacity' => '29 MW',
        ]);

        $equipment = Equipment::create([
            'plta_id' => $plta->id,
            'unit' => 'UNIT 1',
            'system' => 'Cooling System',
            'equipment' => 'Cooling Water Pump 1A',
            'kks' => '10PGB10AP001',
            'assetnum' => $assetnum,
        ]);

        $wo = EquipmentWo::create([
            'equipment_id' => $equipment->id,
            'no_wo' => 'WO-2026-001',
            'description' => 'Kebocoran pada mechanical seal pompa',
            'worktype' => 'CM',
            'wo_status' => 'INPRG',
            'status_otomatis' => $statusOtomatis,
            'status_manual' => null,
            'report_date' => '2026-12-01',
            'durasi_hari' => 4,
            'uploaded_at' => '2026-12-05 08:00:00',
        ]);

        return [$plta, $equipment, $wo];
    }

    public function test_guest_reviewer_can_submit_repair_without_login_and_main_data_stays_unchanged(): void
    {
        [$plta, $equipment, $wo] = $this->seedPltaWithEquipment('abnormal', 'BSGR010001');

        $normalEq = Equipment::create([
            'plta_id' => $plta->id,
            'unit' => 'UNIT 1',
            'system' => 'Turbine',
            'equipment' => 'Governor Oil Pump',
            'kks' => '10MKA10AP001',
            'assetnum' => 'BSGR010002',
        ]);

        EquipmentWo::create([
            'equipment_id' => $normalEq->id,
            'no_wo' => 'WO-2026-002',
            'description' => 'Normal maintenance',
            'worktype' => 'PM',
            'wo_status' => 'COMP',
            'status_otomatis' => 'normal',
            'status_manual' => null,
            'report_date' => '2026-12-01',
            'uploaded_at' => '2026-12-05 08:00:00',
        ]);

        $pltaPage = $this->get(route('plta.show', 'sengguruh'));
        $pltaPage->assertOk();
        $pltaPage->assertSee('data-repair-trigger="BSGR010001"', false);
        $pltaPage->assertDontSee('data-repair-trigger="BSGR010002"', false);

        $response = $this->postJson(route('repair-submissions.store', $equipment->assetnum), [
            'submitted_by_name' => 'Budi Santoso',
            'submitted_by_division' => 'CBM',
            'target_division' => 'SO',
            'repair_comment' => 'Seal pompa sudah diganti dan hasil uji bocor nihil.',
            'repair_date' => '2026-12-05',
            'proposed_status' => 'Normal',
        ]);

        $response->assertCreated()->assertJson([
            'success' => true,
            'submission' => [
                'assetnum' => 'BSGR010001',
                'decision_status' => 'pending',
            ],
        ]);

        $this->assertDatabaseHas('equipment_repair_submissions', [
            'equipment_id' => $equipment->id,
            'plta_id' => $plta->id,
            'submitted_by_name' => 'Budi Santoso',
            'submitted_by_division' => 'CBM',
            'target_division' => 'SO',
            'initial_status' => 'Abnormal',
            'proposed_status' => 'Normal',
            'decision_status' => 'pending',
        ]);

        // Pastikan data utama equipment belum berubah sebelum approval
        $equipment->refresh();
        $wo->refresh();
        $this->assertSame('Abnormal', $equipment->status_operasi);
        $this->assertNull($wo->status_manual);
        $this->assertSame('Kebocoran pada mechanical seal pompa', $wo->description);
        $this->assertSame('2026-12-01', $wo->report_date->toDateString());
    }

    public function test_guest_cannot_submit_repair_for_non_abnormal_equipment_or_duplicate_pending(): void
    {
        [$plta, $abnormalEq] = $this->seedPltaWithEquipment('abnormal', 'BSGR010001');

        $normalEq = Equipment::create([
            'plta_id' => $plta->id,
            'unit' => 'UNIT 1',
            'system' => 'Generator',
            'equipment' => 'Exciter Fan',
            'kks' => '10MKA20',
            'assetnum' => 'BSGR010099',
        ]);

        $this->postJson(route('repair-submissions.store', $normalEq->assetnum), [
            'submitted_by_name' => 'Andi',
            'submitted_by_division' => 'SO',
            'target_division' => 'SO',
            'repair_comment' => 'Sudah dicek dalam kondisi normal.',
            'repair_date' => '2026-12-05',
            'proposed_status' => 'Normal',
        ])->assertUnprocessable();

        // Pengajuan pertama pada abnormal berhasil
        $this->postJson(route('repair-submissions.store', $abnormalEq->assetnum), [
            'submitted_by_name' => 'Andi',
            'submitted_by_division' => 'SO',
            'target_division' => 'CBM',
            'repair_comment' => 'Penggantian bearing sudah selesai dilaksanakan.',
            'repair_date' => '2026-12-05',
            'proposed_status' => 'Normal',
        ])->assertCreated();

        // Pengajuan kedua saat masih pending ditolak (409)
        $this->postJson(route('repair-submissions.store', $abnormalEq->assetnum), [
            'submitted_by_name' => 'Siti',
            'submitted_by_division' => 'CBM',
            'target_division' => 'SO',
            'repair_comment' => 'Coba kirim duplikat pengajuan.',
            'repair_date' => '2026-12-06',
            'proposed_status' => 'Normal',
        ])->assertStatus(409);
    }

    public function test_validation_errors_when_submission_fields_are_missing_or_invalid(): void
    {
        [, $equipment] = $this->seedPltaWithEquipment('abnormal', 'BSGR010001');

        $this->postJson(route('repair-submissions.store', $equipment->assetnum), [
            'submitted_by_name' => '',
            'submitted_by_division' => 'INVALID',
            'target_division' => 'INVALID',
            'repair_comment' => 'abc',
            'repair_date' => 'bukan-tanggal',
            'proposed_status' => 'Not Ready',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'submitted_by_name',
                'submitted_by_division',
                'target_division',
                'repair_comment',
                'repair_date',
                'proposed_status',
            ]);
    }

    public function test_notification_and_approval_routes_respect_role_permissions(): void
    {
        [$plta, $equipment] = $this->seedPltaWithEquipment('abnormal', 'BSGR010001');

        $submission = EquipmentRepairSubmission::create([
            'equipment_id' => $equipment->id,
            'plta_id' => $plta->id,
            'submitted_by_name' => 'Rina',
            'submitted_by_division' => 'SO',
            'target_division' => 'SO',
            'repair_comment' => 'Perbaikan valve telah selesai dan diuji.',
            'repair_date' => '2026-12-05',
            'initial_status' => 'Abnormal',
            'proposed_status' => 'Normal',
            'decision_status' => 'pending',
        ]);

        // Guest tidak boleh mengakses halaman/aksi approval SO
        $this->get(route('repair-submissions.index'))->assertRedirect(route('login'));
        $this->getJson(route('repair-submissions.pending-count'))->assertUnauthorized();
        $this->postJson(route('repair-submissions.approve', $submission))->assertUnauthorized();
        $this->postJson(route('repair-submissions.decline', $submission))->assertUnauthorized();

        // CBM tidak boleh mengakses halaman/aksi approval SO dan tidak melihat ikon notifikasi SO
        $cbm = User::factory()->cbm()->create();
        $this->actingAs($cbm);
        $this->get(route('dashboard'))->assertOk()->assertDontSee('id="topbar-repair-notif"', false);
        $this->get(route('repair-submissions.index'))->assertForbidden();
        $this->getJson(route('repair-submissions.pending-count'))->assertForbidden();
        $this->postJson(route('repair-submissions.approve', $submission))->assertForbidden();
        $this->postJson(route('repair-submissions.decline', $submission))->assertForbidden();

        // SO melihat indikator notifikasi dot merah dan halaman room chat
        $so = User::factory()->create(['role' => User::ROLE_SO]);
        $this->actingAs($so);
        $dash = $this->get(route('dashboard'));
        $dash->assertOk();
        $dash->assertSee('id="topbar-repair-notif"', false);
        $dash->assertSee('notif-dot-badge is-visible', false);
        $this->getJson(route('repair-submissions.pending-count'))->assertOk()->assertJson(['pending_count' => 1]);

        $inbox = $this->get(route('repair-submissions.index'));
        $inbox->assertOk();
        $inbox->assertSee('Rina');
        $inbox->assertSee('PLTA Sengguruh');
        $inbox->assertSee('Cooling Water Pump 1A');
        $inbox->assertSee('Perbaikan valve telah selesai dan diuji.');

        // Tester dapat mengakses saat mode Tester/SO, namun ditolak saat switch ke CBM
        $tester = User::factory()->tester()->create();
        $this->actingAs($tester);
        $this->get(route('repair-submissions.index'))->assertOk();
        $this->post(route('role.switch'), ['role' => User::ROLE_CBM]);
        $this->get(route('repair-submissions.index'))->assertForbidden();
    }

    public function test_so_approve_updates_equipment_status_description_report_date_and_prevents_double_processing(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 6, 14, 30, 0, 'Asia/Jakarta'));

        try {
            [$plta, $equipment, $wo] = $this->seedPltaWithEquipment('abnormal', 'BSGR010001');

            $submission = EquipmentRepairSubmission::create([
                'equipment_id' => $equipment->id,
                'plta_id' => $plta->id,
                'submitted_by_name' => 'Teknisi Lapangan',
                'submitted_by_division' => 'CBM',
                'target_division' => 'SO',
                'repair_comment' => 'Penggantian seal mechanical dan alignment poros selesai.',
                'repair_date' => '2026-12-05',
                'initial_status' => 'Abnormal',
                'proposed_status' => 'Normal',
                'decision_status' => 'pending',
            ]);

            $so = User::factory()->create(['role' => User::ROLE_SO]);
            $this->actingAs($so);

            $res = $this->postJson(route('repair-submissions.approve', $submission));
            $res->assertOk()->assertJson([
                'success' => true,
                'equipment_current_status' => 'Normal',
                'pending_count' => 0,
            ]);

            $equipment->refresh();
            $wo->refresh();
            $submission->refresh();

            $this->assertSame('Normal', $equipment->status_operasi);
            $this->assertSame('normal', $wo->status_manual);
            $this->assertSame('Penggantian seal mechanical dan alignment poros selesai.', $wo->description);
            $this->assertSame('2026-12-06', $wo->report_date->toDateString());
            $this->assertSame(1, $wo->durasi_hari);

            $this->assertSame('approved', $submission->decision_status);
            $this->assertSame($so->id, $submission->reviewed_by);
            $this->assertSame($wo->id, $submission->applied_wo_id);
            $this->assertNotNull($submission->reviewed_at);

            // Indikator merah pada header hilang setelah semua pengajuan diproses
            $dash = $this->get(route('dashboard'));
            $dash->assertOk();
            $dash->assertDontSee('notif-dot-badge is-visible', false);

            // Cegah pemrosesan ulang (Approve/Decline kedua kali)
            $this->postJson(route('repair-submissions.approve', $submission))->assertStatus(409);
            $this->postJson(route('repair-submissions.decline', $submission))->assertStatus(409);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_so_decline_keeps_main_equipment_unchanged_and_allows_future_resubmission(): void
    {
        [$plta, $equipment, $wo] = $this->seedPltaWithEquipment('abnormal', 'BSGR010001');

        $submission = EquipmentRepairSubmission::create([
            'equipment_id' => $equipment->id,
            'plta_id' => $plta->id,
            'submitted_by_name' => 'Reviewer Lapangan',
            'submitted_by_division' => 'SO',
            'target_division' => 'SO',
            'repair_comment' => 'Laporan awal belum lengkap.',
            'repair_date' => '2026-12-05',
            'initial_status' => 'Abnormal',
            'proposed_status' => 'Normal',
            'decision_status' => 'pending',
        ]);

        $so = User::factory()->create(['role' => User::ROLE_SO]);
        $this->actingAs($so);

        $res = $this->postJson(route('repair-submissions.decline', $submission));
        $res->assertOk()->assertJson([
            'success' => true,
            'equipment_current_status' => 'Abnormal',
            'pending_count' => 0,
        ]);

        $equipment->refresh();
        $wo->refresh();
        $submission->refresh();

        $this->assertSame('Abnormal', $equipment->status_operasi);
        $this->assertNull($wo->status_manual);
        $this->assertSame('Kebocoran pada mechanical seal pompa', $wo->description);
        $this->assertSame('2026-12-01', $wo->report_date->toDateString());
        $this->assertSame('declined', $submission->decision_status);
        $this->assertSame($so->id, $submission->reviewed_by);
        $this->assertNotNull($submission->reviewed_at);

        // Tidak boleh diproses ulang
        $this->postJson(route('repair-submissions.approve', $submission))->assertStatus(409);

        // Reviewer tanpa login dapat mengirim pengajuan ulang setelah pengajuan sebelumnya ditolak
        auth()->logout();
        $this->postJson(route('repair-submissions.store', $equipment->assetnum), [
            'submitted_by_name' => 'Reviewer Lapangan',
            'submitted_by_division' => 'SO',
            'target_division' => 'SO',
            'repair_comment' => 'Sudah dilengkapi bukti pengukuran kebocoran dan perbaikan.',
            'repair_date' => '2026-12-06',
            'proposed_status' => 'Normal',
        ])->assertCreated();
    }

    public function test_bilingual_i18n_keys_and_localized_api_responses_work_for_id_and_en(): void
    {
        [, $equipment] = $this->seedPltaWithEquipment('abnormal', 'BSGR010001');

        // 1. Halaman PLTA untuk Reviewer mengandung atribut data-i18n & kamus ID/EN
        $pltaPage = $this->get(route('plta.show', 'sengguruh'));
        $pltaPage->assertOk();
        $pltaPage->assertSee('data-i18n="repair_propose_btn"', false);
        $pltaPage->assertSee('data-i18n="repair_modal_title"', false);
        $pltaPage->assertSee('data-i18n="repair_label_submitter_name"', false);
        $pltaPage->assertSee("repair_submit_success: 'Pengajuan Berhasil Dikirim'", false);
        $pltaPage->assertSee("repair_submit_success: 'Submission Sent Successfully'", false);

        // 2. Validasi error dalam Bahasa Inggris saat X-App-Locale = en
        $enValidation = $this->withHeaders(['X-App-Locale' => 'en'])
            ->postJson(route('repair-submissions.store', $equipment->assetnum), [
                'submitted_by_name' => '',
                'submitted_by_division' => '',
                'target_division' => '',
                'repair_comment' => '',
                'repair_date' => '',
                'proposed_status' => 'Normal',
            ]);
        $enValidation->assertUnprocessable()
            ->assertJsonPath('errors.submitted_by_name.0', 'Submitter name is required.')
            ->assertJsonPath('errors.repair_comment.0', 'Repair description is required.');

        // 3. Validasi error dalam Bahasa Indonesia saat X-App-Locale = id
        $idValidation = $this->withHeaders(['X-App-Locale' => 'id'])
            ->postJson(route('repair-submissions.store', $equipment->assetnum), [
                'submitted_by_name' => '',
                'submitted_by_division' => '',
                'target_division' => '',
                'repair_comment' => '',
                'repair_date' => '',
                'proposed_status' => 'Normal',
            ]);
        $idValidation->assertUnprocessable()
            ->assertJsonPath('errors.submitted_by_name.0', 'Nama penginput wajib diisi.')
            ->assertJsonPath('errors.repair_comment.0', 'Deskripsi perbaikan wajib diisi.');

        // 4. Submit sukses dalam Bahasa Inggris, lalu duplikat pending dalam Bahasa Inggris
        $enCreate = $this->withHeaders(['X-App-Locale' => 'en'])
            ->postJson(route('repair-submissions.store', $equipment->assetnum), [
                'submitted_by_name' => 'Alex Pratama',
                'submitted_by_division' => 'CBM',
                'target_division' => 'SO',
                'repair_comment' => 'Konten asli dari pengguna tetap utuh tanpa diterjemahkan.',
                'repair_date' => '2026-12-05',
                'proposed_status' => 'Normal',
            ]);
        $enCreate->assertCreated()
            ->assertJsonPath('message', 'Submission sent successfully to SO and awaiting SO verification.');

        $this->withHeaders(['X-App-Locale' => 'en'])
            ->postJson(route('repair-submissions.store', $equipment->assetnum), [
                'submitted_by_name' => 'Alex Pratama',
                'submitted_by_division' => 'CBM',
                'target_division' => 'SO',
                'repair_comment' => 'Duplikat.',
                'repair_date' => '2026-12-05',
                'proposed_status' => 'Normal',
            ])
            ->assertStatus(409)
            ->assertJsonPath('message', 'This equipment still has a pending repair submission awaiting SO decision.');

        // 5. Halaman SO memuat atribut data-i18n, ISO timestamps, dan respons Approve/Decline berbahasa Inggris
        $so = User::factory()->create(['role' => User::ROLE_SO]);
        $this->actingAs($so);

        $inbox = $this->get(route('repair-submissions.index'));
        $inbox->assertOk();
        $inbox->assertSee('data-i18n="repair_inbox_title"', false);
        $inbox->assertSee('data-i18n="repair_tab_pending"', false);
        $inbox->assertSee('data-i18n="repair_readonly_note"', false);
        $inbox->assertSee('repair_date_iso', false);
        $inbox->assertSee('submitted_at_iso', false);
        $inbox->assertSee('Konten asli dari pengguna tetap utuh tanpa diterjemahkan.');

        $submission = EquipmentRepairSubmission::firstOrFail();

        $approveEn = $this->withHeaders(['X-App-Locale' => 'en'])
            ->postJson(route('repair-submissions.approve', $submission));
        $approveEn->assertOk()
            ->assertJsonPath('message', 'Submission approved. Equipment status and details have been updated.')
            ->assertJsonPath('submission.repair_comment', 'Konten asli dari pengguna tetap utuh tanpa diterjemahkan.')
            ->assertJsonPath('submission.repair_date_iso', '2026-12-05');

        $this->withHeaders(['X-App-Locale' => 'en'])
            ->postJson(route('repair-submissions.decline', $submission))
            ->assertStatus(409)
            ->assertJsonPath('error', 'This submission has already been processed (Approved).');
    }

    public function test_latest_so_operational_upload_overrides_previous_approval_and_preserves_history(): void
    {
        $ampelgading = Plta::create([
            'nama_plta' => 'PLTA Ampelgading',
            'kode_prefix' => 'BAMG',
            'slug' => 'ampelgading',
            'location' => 'Malang',
            'capacity' => '10 MW',
        ]);

        $sengguruh = Plta::create([
            'nama_plta' => 'PLTA Sengguruh',
            'kode_prefix' => 'BSGR',
            'slug' => 'sengguruh',
            'location' => 'Malang',
            'capacity' => '29 MW',
        ]);

        $targetEq = Equipment::create([
            'plta_id' => $ampelgading->id,
            'unit' => 'UNIT 1',
            'system' => 'Turbine',
            'equipment' => 'Main Inlet Valve',
            'kks' => '10MKA01',
            'assetnum' => 'BAMG000050',
        ]);

        $otherAmpelgadingEq = Equipment::create([
            'plta_id' => $ampelgading->id,
            'unit' => 'UNIT 1',
            'system' => 'Cooling',
            'equipment' => 'Cooling Pump',
            'kks' => '10PGB01',
            'assetnum' => 'BAMG000051',
        ]);

        $otherPltaEq = Equipment::create([
            'plta_id' => $sengguruh->id,
            'unit' => 'UNIT 1',
            'system' => 'Generator',
            'equipment' => 'Stator Winding',
            'kks' => '10GEN01',
            'assetnum' => 'BSGR010001',
        ]);

        EquipmentWo::create([
            'equipment_id' => $otherAmpelgadingEq->id,
            'no_wo' => 'WO-OTHER-1',
            'description' => 'Normal operation',
            'worktype' => 'PM',
            'wo_status' => 'CLOSE',
            'status_otomatis' => 'normal',
            'report_date' => '2026-09-01',
            'uploaded_at' => '2026-09-01 08:00:00',
        ]);

        EquipmentWo::create([
            'equipment_id' => $otherPltaEq->id,
            'no_wo' => 'WO-OTHER-2',
            'description' => 'Normal operation',
            'worktype' => 'PM',
            'wo_status' => 'CLOSE',
            'status_otomatis' => 'normal',
            'report_date' => '2026-09-01',
            'uploaded_at' => '2026-09-01 08:00:00',
        ]);

        $so = User::factory()->create(['role' => User::ROLE_SO]);
        $excelService = app(ExcelUploadService::class);

        try {
            // ── SEPTEMBER: SO upload data operasional Abnormal untuk BAMG000050 ──
            Carbon::setTestNow(Carbon::create(2026, 9, 10, 9, 0, 0, 'Asia/Jakarta'));
            $this->actingAs($so);

            $sepValidation = $excelService->validate([[
                '_row_number' => '2',
                'NO WO' => 'WO-SEP-050',
                'DESCRIPTION' => 'Kebocoran oli hidrolik valve',
                'WORKTYPE' => 'CM',
                'STATUS' => 'INPRG',
                'ASSETNUM' => 'BAMG000050',
                'REPORTDATE' => '2026-09-09',
            ]]);
            $this->assertEmpty($sepValidation['errors']);
            $excelService->commitProtected($sepValidation['valid'], 'sep_wo.xlsx', 1, 0);

            $this->assertSame('Abnormal', $targetEq->fresh()->status_operasi);

            // ── SEPTEMBER: Reviewer mengajukan perbaikan jadi Normal, SO Approve ──
            Carbon::setTestNow(Carbon::create(2026, 9, 15, 11, 0, 0, 'Asia/Jakarta'));
            auth()->logout();

            $this->postJson(route('repair-submissions.store', 'BAMG000050'), [
                'submitted_by_name' => 'Teknisi Ampelgading',
                'submitted_by_division' => 'SO',
                'target_division' => 'SO',
                'repair_comment' => 'Seal valve sudah diganti dan tidak ada kebocoran.',
                'repair_date' => '2026-09-14',
                'proposed_status' => 'Normal',
            ])->assertCreated();

            $submission = EquipmentRepairSubmission::firstOrFail();

            $this->actingAs($so);
            $this->postJson(route('repair-submissions.approve', $submission))->assertOk();

            $this->assertSame('Normal', $targetEq->fresh()->status_operasi);

            // ── OKTOBER: SO upload data operasional baru Abnormal untuk BAMG000050 ──
            Carbon::setTestNow(Carbon::create(2026, 10, 5, 10, 0, 0, 'Asia/Jakarta'));

            $octValidation = $excelService->validate([[
                '_row_number' => '2',
                'NO WO' => 'WO-OKT-050',
                'DESCRIPTION' => 'Tekanan aktuator turun saat beban puncak',
                'WORKTYPE' => 'CM',
                'STATUS' => 'APPR',
                'ASSETNUM' => 'BAMG000050',
                'REPORTDATE' => '2026-10-04',
            ]]);
            $this->assertEmpty($octValidation['errors']);
            $excelService->commitProtected($octValidation['valid'], 'okt_wo.xlsx', 1, 0);

            // Status BAMG000050 wajib mengikuti input operasional terbaru Oktober -> Abnormal
            $freshTarget = $targetEq->fresh();
            $this->assertSame('Abnormal', $freshTarget->status_operasi);

            // Equipment lain & PLTA lain tidak terpengaruh
            $this->assertSame('Normal', $otherAmpelgadingEq->fresh()->status_operasi);
            $this->assertSame('Normal', $otherPltaEq->fresh()->status_operasi);

            // Histori pengajuan & approval September tetap tersimpan utuh
            $submission->refresh();
            $this->assertSame('approved', $submission->decision_status);
            $this->assertSame('Seal valve sudah diganti dan tidak ada kebocoran.', $submission->repair_comment);
            $this->assertSame($so->id, $submission->reviewed_by);

            // Halaman PLTA & Reviewer melihat status Abnormal terbaru dan bisa mengajukan perbaikan baru di Oktober
            auth()->logout();
            $pltaPage = $this->get(route('plta.show', 'ampelgading'));
            $pltaPage->assertOk();
            $pltaPage->assertSee('data-repair-trigger="BAMG000050"', false);

            $this->postJson(route('repair-submissions.store', 'BAMG000050'), [
                'submitted_by_name' => 'Reviewer Oktober',
                'submitted_by_division' => 'SO',
                'target_division' => 'SO',
                'repair_comment' => 'Kalibrasi ulang aktuator selesai dilakukan.',
                'repair_date' => '2026-10-06',
                'proposed_status' => 'Normal',
            ])->assertCreated();
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_latest_normal_upload_is_not_hijacked_by_older_abnormal_wo_or_stale_manual_status(): void
    {
        $ampelgading = Plta::create([
            'nama_plta' => 'PLTA Ampelgading',
            'kode_prefix' => 'BAMG',
            'slug' => 'ampelgading',
            'location' => 'Malang',
            'capacity' => '10 MW',
        ]);

        $equipment = Equipment::create([
            'plta_id' => $ampelgading->id,
            'unit' => 'UNIT 1',
            'system' => 'Turbine',
            'equipment' => 'Governor Valve',
            'kks' => '10GOV01',
            'assetnum' => 'BAMG000055',
        ]);

        // Upload lama (September): Abnormal
        EquipmentWo::create([
            'equipment_id' => $equipment->id,
            'no_wo' => 'WO-OLD',
            'description' => 'Masalah lama September',
            'worktype' => 'CM',
            'wo_status' => 'INPRG',
            'status_otomatis' => 'abnormal',
            'status_manual' => 'normal',
            'report_date' => '2026-09-01',
            'uploaded_at' => '2026-09-10 08:00:00',
        ]);

        // Upload baru (Oktober): Normal (CLOSE), status_manual null — WO lama tidak boleh membajak status terbaru
        EquipmentWo::create([
            'equipment_id' => $equipment->id,
            'no_wo' => 'WO-NEW',
            'description' => 'Perbaikan selesai Oktober',
            'worktype' => 'CM',
            'wo_status' => 'CLOSE',
            'status_otomatis' => 'normal',
            'status_manual' => null,
            'report_date' => '2026-10-05',
            'uploaded_at' => '2026-10-05 08:00:00',
        ]);

        $this->assertSame('Normal', $equipment->fresh()->status_operasi);

        // Jika upload lebih baru lagi (November) datang dengan status Abnormal, meski WO lama punya status_manual='normal', status menjadi Abnormal
        EquipmentWo::create([
            'equipment_id' => $equipment->id,
            'no_wo' => 'WO-NOV',
            'description' => 'Temuan baru November',
            'worktype' => 'CM',
            'wo_status' => 'APPR',
            'status_otomatis' => 'abnormal',
            'status_manual' => null,
            'report_date' => '2026-11-01',
            'uploaded_at' => '2026-11-01 08:00:00',
        ]);

        $this->assertSame('Abnormal', $equipment->fresh()->status_operasi);
    }

    public function test_second_excel_upload_replaces_old_wo_data_completely_without_duplicate_descriptions(): void
    {
        $sengguruh = Plta::create([
            'nama_plta' => 'PLTA Sengguruh',
            'kode_prefix' => 'BSGR',
            'slug' => 'sengguruh',
            'location' => 'Malang',
            'capacity' => '29 MW',
        ]);

        $eq78 = Equipment::create([
            'plta_id' => $sengguruh->id,
            'unit' => 'UNIT 1',
            'system' => 'Generator',
            'equipment' => 'PT Generator #1 Sengguruh',
            'kks' => '10GEN01',
            'assetnum' => 'BSGR010078',
        ]);

        $eq79 = Equipment::create([
            'plta_id' => $sengguruh->id,
            'unit' => 'UNIT 1',
            'system' => 'Turbine',
            'equipment' => 'Valve #1 Sengguruh',
            'kks' => '10TRB01',
            'assetnum' => 'BSGR010079',
        ]);

        $so = User::factory()->create(['role' => User::ROLE_SO]);
        $excelService = app(ExcelUploadService::class);

        // 1. Upload pertama: BSGR010078 & BSGR010079 Abnormal
        $this->actingAs($so);
        $first = $excelService->validate([
            [
                '_row_number' => '2',
                'NO WO' => 'WO-078',
                'DESCRIPTION' => 'Pelaksanaan Assessment PT Generator #1 Sengguruh',
                'WORKTYPE' => 'CM',
                'STATUS' => 'INPRG',
                'ASSETNUM' => 'BSGR010078',
                'REPORTDATE' => '2026-11-01',
            ],
            [
                '_row_number' => '3',
                'NO WO' => 'WO-079',
                'DESCRIPTION' => 'Temuan lama pada file pertama',
                'WORKTYPE' => 'CM',
                'STATUS' => 'APPR',
                'ASSETNUM' => 'BSGR010079',
                'REPORTDATE' => '2026-11-01',
            ],
        ]);
        $excelService->commitProtected($first['valid'], 'upload_1.xlsx', 2, 0);

        $this->assertSame('Abnormal', $eq78->fresh()->status_operasi);
        $this->assertSame(1, $eq78->wos()->count());

        // 2. Pengajuan Reviewer & Approval SO -> status Normal & deskripsi berubah jadi deskripsi manual
        auth()->logout();
        $this->postJson(route('repair-submissions.store', 'BSGR010078'), [
            'submitted_by_name' => 'Reviewer Lapangan',
            'submitted_by_division' => 'SO',
            'target_division' => 'SO',
            'repair_comment' => 'Deskripsi manual hasil perbaikan PT Generator #1',
            'repair_date' => '2026-11-05',
            'proposed_status' => 'Normal',
        ])->assertCreated();

        $submission = EquipmentRepairSubmission::firstOrFail();

        $this->actingAs($so);
        $this->postJson(route('repair-submissions.approve', $submission))->assertOk();
        $this->assertSame('Normal', $eq78->fresh()->status_operasi);
        $this->assertSame('Deskripsi manual hasil perbaikan PT Generator #1', $eq78->wos()->first()->description);

        // 3. Upload kedua: hanya berisi BSGR010078 (Abnormal, deskripsi Pelaksanaan Assessment PT Generator #1 Sengguruh)
        $second = $excelService->validate([
            [
                '_row_number' => '2',
                'NO WO' => 'WO-078',
                'DESCRIPTION' => 'Pelaksanaan Assessment PT Generator #1 Sengguruh',
                'WORKTYPE' => 'CM',
                'STATUS' => 'INPRG',
                'ASSETNUM' => 'BSGR010078',
                'REPORTDATE' => '2026-12-01',
            ],
        ]);
        $excelService->commitProtected($second['valid'], 'upload_2.xlsx', 1, 0);

        // Pastikan hanya ada 1 deskripsi sesuai file terbaru dan data file lama ter-reset sepenuhnya
        $fresh78 = $eq78->fresh();
        $this->assertSame('Abnormal', $fresh78->status_operasi);
        $this->assertSame(1, $fresh78->wos()->count());
        $this->assertSame('Pelaksanaan Assessment PT Generator #1 Sengguruh', $fresh78->wos()->first()->description);
        $this->assertNull($fresh78->wos()->first()->status_manual);

        // Equipment dari file pertama yang tidak ada di file kedua ikut ter-reset
        $fresh79 = $eq79->fresh();
        $this->assertSame(0, $fresh79->wos()->count());
        $this->assertSame('Normal', $fresh79->status_operasi);

        // Tampilan halaman PLTA Sengguruh hanya menampilkan 1 deskripsi terbaru (bukan 2)
        $pltaPage = $this->get(route('plta.show', 'sengguruh'));
        $pltaPage->assertOk();
        $pltaPage->assertSee('Pelaksanaan Assessment PT Generator #1 Sengguruh');
        $pltaPage->assertDontSee('Deskripsi manual hasil perbaikan PT Generator #1');
        $pltaPage->assertDontSee('Temuan lama pada file pertama');

        // Histori pengajuan & keputusan approval sebelumnya tetap tersimpan
        $submission->refresh();
        $this->assertSame('approved', $submission->decision_status);
        $this->assertSame('Deskripsi manual hasil perbaikan PT Generator #1', $submission->repair_comment);
    }
}
