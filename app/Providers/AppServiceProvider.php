<?php

namespace App\Providers;

use App\Models\EquipmentRepairSubmission;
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
        });
    }
}
