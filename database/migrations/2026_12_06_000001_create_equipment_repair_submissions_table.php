<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipment_repair_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')
                ->constrained('equipments')
                ->cascadeOnDelete();
            $table->foreignId('plta_id')
                ->constrained('pltas')
                ->cascadeOnDelete();
            $table->string('submitted_by_name', 100);
            $table->enum('submitted_by_division', ['SO', 'CBM']);
            $table->enum('target_division', ['SO', 'CBM'])->index();
            $table->text('repair_comment');
            $table->date('repair_date');
            $table->string('initial_status', 20);
            $table->enum('proposed_status', ['Normal', 'Abnormal']);
            $table->enum('decision_status', ['pending', 'approved', 'declined'])
                ->default('pending')
                ->index();
            $table->foreignId('applied_wo_id')
                ->nullable()
                ->constrained('equipment_wo')
                ->nullOnDelete();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['equipment_id', 'decision_status'], 'repair_sub_eq_decision_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment_repair_submissions');
    }
};
