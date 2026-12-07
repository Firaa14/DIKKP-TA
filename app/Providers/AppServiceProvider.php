<?php

namespace App\Providers;

use App\Models\CbmReminder;
use App\Models\EquipmentRepairSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $user = auth()->user();
            $canReviewRepairs = $user !== null && $user->canEditEquipmentStatus();

            $pendingRepairCount = 0;
            if ($canReviewRepairs && Schema::hasTable('equipment_repair_submissions')) {
                $pendingRepairCount = EquipmentRepairSubmission::pending()->count();
            }

            $view->with('canReviewRepairs', $canReviewRepairs);
            $view->with('pendingRepairCount', $pendingRepairCount);

            // pengingat cbm: cbm/tester membalas, reviewer (guest)/tester mengirim
            $canReviewReminders = $user !== null && $user->canAccessCbmWrite();
            $canSendCbmReminder = $user === null || $user->activeRole() === User::ROLE_TESTER;

            $pendingReminderCount = 0;
            if ($canReviewReminders && Schema::hasTable('cbm_reminders')) {
                $pendingReminderCount = CbmReminder::pending()->count();
            }

            $view->with('canReviewReminders', $canReviewReminders);
            $view->with('canSendCbmReminder', $canSendCbmReminder);
            $view->with('pendingReminderCount', $pendingReminderCount);
        });
    }
}