<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\TaskTrainingCertificate;

class UpdateCertificateStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-certificate-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

        /**************************
         * Never expire *
         * ************************/
        TaskTrainingCertificate::whereNot('status',6)->whereNull('expiry_date')
            ->update(['status' => 5]);

        /**************************
         * Already expired *
         * ************************/
        TaskTrainingCertificate::whereNot('status',6)->whereNotNull('expiry_date')->where('expiry_date', '<', $today)
            ->update(['status' => 4]);

        /**************************
         * Expiring THIS month * 
         * ************************/
        TaskTrainingCertificate::whereNot('status',6)->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [
                $current_month_start,
                $current_month_end
            ])
            ->update(['status' => 2]);

        /**************************
         * Expiring NEXT month *
         * ************************/
        TaskTrainingCertificate::whereNot('status',6)->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [
                $next_month_start,
                $next_month_end
            ])
            ->update(['status' => 3]);

        /**************************
         * Valid (remaining future)
         **************************/
        TaskTrainingCertificate::whereNot('status',6)->whereNotNull('expiry_date')
            ->where('expiry_date', '>', $next_month_end)
            ->update(['status' => 1]);



        $this->info('Training certificate statuses updated successfully.');
    }
}