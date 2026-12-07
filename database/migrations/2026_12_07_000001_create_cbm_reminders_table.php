<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // pengingat dari reviewer (tanpa login) ke bagian cbm
    // tidak menyentuh cbm_measurements maupun equipment_wo
    public function up(): void
    {
        Schema::create('cbm_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plta_id')->constrained('pltas')->cascadeOnDelete();
            $table->string('parameter', 30)->nullable();
            $table->string('submitted_by_name', 100);
            $table->string('submitted_by_division', 50);
            $table->text('message');

            // pending | will_update | not_needed
            $table->string('decision_status', 20)->default('pending')->index();
            $table->text('reply_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['plta_id', 'parameter', 'decision_status'], 'cbm_reminders_plta_param_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cbm_reminders');
    }
};