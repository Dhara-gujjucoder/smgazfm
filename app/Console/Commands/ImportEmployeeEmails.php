<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ImportEmployeeEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-employee-emails {file}';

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
        $filePath = $this->argument('file');

        Log::info("Starting import of employee emails from file: {$filePath}");

        if (!file_exists($filePath)) {
            $this->error('❌ Excel file not found.');
            Log::error("Excel file not found: {$filePath}");
            return Command::FAILURE;
        }

        // Load Excel
        $rows = Excel::toCollection(null, $filePath)[0];

        Log::info("Loaded Excel file successfully");

        // Skip first 3 rows (logo, title, meta)
        $rows = $rows->slice(3);

        Log::info("Skipped first 3 rows");

        if ($rows->isEmpty()) {
            $this->error('❌ Excel file is empty.');
            Log::error("Excel file is empty after skipping rows");
            return Command::FAILURE;
        }

        // Remove header row (Row 4)
        $header = $rows->shift();

        Log::info("Removed header row");

        $totalRows = $rows->count();

        $this->info("📂 Processing {$totalRows} records (starting from Excel row 5)");
        Log::info("Processing {$totalRows} records");
        $this->newLine();

        $bar = $this->output->createProgressBar($totalRows);
        $bar->start();

        // Counters
        $excelEligible    = 0;
        $dbEligibleCount  = 0;
        $successCount     = 0;
        $unmatchedRecords = [];

        $duplicateEmailCount = 0;
        $duplicateEmailRecords = [];
        $duplicateEmailsSeen = []; // track duplicates within Excel also

        // Track users (keyed for uniqueness)
        $eligibleDbUsers  = [];   // [user_id => user]
        $importedUsers    = [];   // [user_id => user]
        $unmatchedFromExcel = []; // [employee_id => string]

        // For reporting
        $importedRows = [];

        foreach ($rows as $index => $row) {

            $bar->advance();

            $rowNumber  = $index + 5;

            // Columns: B = Employee ID, E = Email
            $employeeId = $row[1] ?? null;
            $email      = trim($row[4] ?? '');

            Log::info("Processing row {$rowNumber}: Employee ID {$employeeId}, Email {$email}");

            // Ignore non-numeric IDs completely
            if (!is_numeric($employeeId)) {
                $unmatchedRecords[] = $row->toArray();
                Log::warning("Skipping non-numeric Employee ID: {$employeeId}");
                continue;
            }

            $excelEligible++;

            /**
             * Check eligible DB user
             */
            $user = DB::table('users')
                ->where('payroll_id', $employeeId)
                ->whereIn('learner_type', [1, 2, 3])
                ->where('imported', 1)
                ->first();

            /**
             * UNMATCHED FROM EXCEL
             * (no eligible DB user)
             */
            if (!$user) {

                if (!isset($unmatchedFromExcel[$employeeId])) {
                    if (empty($email)) {
                        $unmatchedFromExcel[$employeeId] =
                            "Unmatched From Excel : Employee ID {$employeeId} (Email missing)";
                    } else {
                        $unmatchedFromExcel[$employeeId] =
                            "Unmatched From Excel : Employee ID {$employeeId} | Email: {$email}";
                    }
                }
                $unmatchedRecords[] = $row->toArray();
                Log::warning("No eligible user found for Employee ID {$employeeId}");
                continue;
            }

            /**
             * ELIGIBLE FROM DB (count once)
             */
            if (!isset($eligibleDbUsers[$user->id])) {
                $eligibleDbUsers[$user->id] = $user;
                $dbEligibleCount++;
            }

            /**
             * Email missing → cannot import, but still eligible DB
             */
            if (empty($email)) {
                Log::warning("Email missing for Employee ID {$employeeId}");
                continue;
            }

            /**
             * IMPORT USER
             */
            /**
             * CHECK DUPLICATE EMAIL IN DB
            */
            $emailExists = DB::table('users')
                ->where('email', $email)
                ->where('id', '!=', $user->id)
                ->exists();

            /**
             * CHECK DUPLICATE EMAIL IN EXCEL FILE ALSO
             */
            if ($emailExists || isset($duplicateEmailsSeen[$email])) {

                $duplicateEmailRecords[] = [
                    'payroll_id' => $employeeId,
                    'email'      => $email,
                    'name'       => $user->name ?? '',
                    'reason'     => $emailExists ? 'Duplicate in DB' : 'Duplicate in Excel'
                ];

                $duplicateEmailCount++;

                Log::warning("Duplicate email {$email} for Employee ID {$employeeId}, reason: " . ($emailExists ? 'Duplicate in DB' : 'Duplicate in Excel'));

                continue; // SKIP IMPORT
            }

            /**
             * MARK EMAIL AS USED
             */
            $duplicateEmailsSeen[$email] = true;


            /**
             * IMPORT USER
             */
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'email'       => $email,
                    'imported'    => 2,
                    'updated_at'  => now(),
                ]);

            $importedUsers[$user->id] = $user;

            $importedRows[] =
                "Imported : Payroll ID {$employeeId} | {$email}";

            $successCount++;

            Log::info("Successfully imported email {$email} for user ID {$user->id}, Payroll ID {$employeeId}");

        }

        $bar->finish();
        $this->newLine(2);

        Log::info("Import processing completed. Eligible from Excel: {$excelEligible}, Imported: {$successCount}, Duplicates: {$duplicateEmailCount}");

        /**
         * Skipped from DB = Eligible − Imported
         */
        $skippedFromDb = DB::table('users')
                ->whereIn('learner_type',  [1, 2, 3])
                ->where('imported', 1)->get();

        // -------------------------
        // REPORT FILE
        // -------------------------
        $reportDir = public_path('reports');
        File::ensureDirectoryExists($reportDir);

        $fileName   = 'employee_import_report_' . now()->format('Ymd_His') . '.txt';
        $reportPath = "{$reportDir}/{$fileName}";

        $report  = "EMPLOYEE EMAIL IMPORT REPORT\n";
        $report .= "=====================================\n";
        $report .= "Date        : " . now() . "\n";
        $report .= "Source File : {$filePath}\n\n";

        $report .= "SUMMARY\n";
        $report .= "-------------------------------------\n";
        $report .= "Excel rows processed          : {$totalRows}\n";
        $report .= "Excel eligible rows           : {$excelEligible}\n";
        // $report .= "Eligible users from DB        : {$dbEligibleCount}\n";
        $report .= "Successfully imported         : {$successCount}\n";
        $report .= "Duplicate emails skipped      : {$duplicateEmailCount}\n";
        $report .= "Skipped from DB               : " . count($skippedFromDb) . "\n";
        $report .= "Unmatched rows from Excel     : " . count($unmatchedFromExcel) . "\n\n";

        $report .= "IMPORTED RECORDS\n";
        $report .= "-------------------------------------\n";
        $report .= $importedRows
            ? implode("\n", $importedRows)
            : "None";
        $report .= "\n\n";

        $report .= "SKIPPED FROM DB\n";
        $report .= "-------------------------------------\n";

        if ($skippedFromDb) {
            foreach ($skippedFromDb as $user) {
                $report .= "Skipped From DB : Payroll ID {$user->payroll_id} | Name: {$user->name}\n";
            }
        } else {
            $report .= "None\n";
        }

        $report .= "\nUNMATCHED FROM EXCEL\n";
        $report .= "-------------------------------------\n";
        $report .= $unmatchedFromExcel
            ? implode("\n", $unmatchedFromExcel)
            : "None";

        file_put_contents($reportPath, $report);

        Log::info("Generated report file: {$reportPath}");

        // -------------------------
        // FINAL CONSOLE OUTPUT
        // -------------------------
        $this->info('✅ Import completed successfully');
        $this->line('-------------------------------------');
        $this->info("Excel eligible rows       : {$excelEligible}");
        $this->info("Eligible users from DB    : {$dbEligibleCount}");
        $this->info("Imported users            : {$successCount}");
        $this->info("Duplicate emails skipped  : {$duplicateEmailCount}");
        $this->info("Skipped from DB           : " . count($skippedFromDb));
        $this->info("Unmatched from Excel      : " . count($unmatchedFromExcel));
        $this->info("📄 Report file            : {$reportPath}");
        $this->info("🌐 Download URL           : " . url("reports/{$fileName}"));

        // ---------------------------------------------------------
        // NEW SECTION: GENERATE UNMATCHED CSV (No extra files needed)
        // ---------------------------------------------------------
        if (!empty($unmatchedRecords)) {
            $reportDir = public_path('reports');
            File::ensureDirectoryExists($reportDir);

            $csvFileName = 'Enabled and not expired users 2026.01.22_remaining_' . now()->format('Ymd_His') . '.csv';
            $csvPath = $reportDir . '/' . $csvFileName;
 
            $fileHandle = fopen($csvPath, 'w');

            // Add BOM for Excel UTF-8 compatibility
            fprintf($fileHandle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Add the headers from the original file
            fputcsv($fileHandle, [
                'Name', 'Employee ID', 'First name', 'Last name', 'Email', 'Parent', 'Description'
            ]);

            // Add the data rows
            foreach ($unmatchedRecords as $record) {
                fputcsv($fileHandle, $record);
            }

            fclose($fileHandle);

            $this->warn("⚠️ " . count($unmatchedRecords) . " records were unmatched or invalid.");
            $this->info("📊 Unmatched Records File: " . url("reports/{$csvFileName}"));

            Log::info("Generated unmatched CSV: {$csvPath}");
        }

        // ---------------------------------------------------------
        // GENERATE DUPLICATE EMAIL CSV FILE
        // ---------------------------------------------------------
        if (!empty($duplicateEmailRecords)) {

            $duplicateFileName =
                'duplicate_email_records_' . now()->format('Ymd_His') . '.csv';

            $duplicatePath = $reportDir . '/' . $duplicateFileName;

            $fileHandle = fopen($duplicatePath, 'w');

            // UTF-8 BOM
            fprintf($fileHandle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($fileHandle, [
                'Payroll ID',
                'Name',
                'Email',
                'Reason'
            ]);

            foreach ($duplicateEmailRecords as $record) {

                fputcsv($fileHandle, [
                    $record['payroll_id'],
                    $record['name'],
                    $record['email'],
                    $record['reason']
                ]);
            }

            fclose($fileHandle);

            $this->warn("⚠️ {$duplicateEmailCount} duplicate emails skipped.");
            $this->info("📊 Duplicate File: " . url("reports/{$duplicateFileName}"));

            Log::info("Generated duplicate CSV: {$duplicatePath}");
        }

        Log::info("Import command completed successfully");

        return Command::SUCCESS;
    }
}
