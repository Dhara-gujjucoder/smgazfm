<?php

namespace App\Console\Commands;

use App\Models\LearnerCertificate;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\TaskTrainingCertificate;

class UpdateCourseCertificateStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-course-certificate-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update course certificate statuses based on their expiry dates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        $current_month_start = $today->copy()->startOfMonth();
        $current_month_end   = $today->copy()->endOfMonth();

        $next_month_start = $today->copy()->addMonth()->startOfMonth();
        $next_month_end   = $today->copy()->addMonth()->endOfMonth();

        // 1️ Expired (highest priority)
        LearnerCertificate::whereNotNull('expiry_date')
            ->where('expiry_date', '<', $today)
            ->update(['status' => 4]);

        // 2️ Expiring this month
        LearnerCertificate::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$current_month_start, $current_month_end])
            ->update(['status' => 2]);

        // 3️ Expiring next month
        LearnerCertificate::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$next_month_start, $next_month_end])
            ->update(['status' => 3]);

        // 4️ No expiry
        LearnerCertificate::whereNull('expiry_date')
            ->update(['status' => 1]);

        $this->info('Course certificates status updated successfully.');
    }
}
