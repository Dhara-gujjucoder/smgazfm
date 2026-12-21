<?php

namespace App\Imports;

use App\Jobs\SendBulkUserWelcomeJob;
use App\Models\Category;
use App\Models\CategoryConnection;
use App\Models\Company;
use App\Models\Department;
use App\Models\Group;
use App\Models\TrainingLocation;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    private $skippedRows = [];
    private $successfulRows = [];
    protected $createdUsers = [];
    private $successfulCount = 0;
    private $totalCount = 0;

    public function chunkSize(): int
    {
        return 500;
    }

    public function collection(Collection $rows): void
    {
        // Remember if there is no email column in any excel add the empty row for it to be skipped, and where employee type is S add a random email to continue the import
        foreach ($rows as $index => $row) {
            $skipReason = [];
            $primaryLoc = null;
            $dept_id = null;
            $company_id = null;
            $empl_id = trim($row['empl_id']);
            $employee_type = trim($row['employee_type'] ?? ''); // Just rename the excel Column to Employee Type - for this excel\\192.168.0.11\project-status\SMGLMS\CopperCoreLearning\importusers\second

            $email = trim($row['email']);
            // use Below fields during import from \\192.168.0.11\project-status\SMGLMS\CopperCoreLearning\importusers\firstimport
            $firstname = trim($row['first_name']);
            $lastname = trim($row['last_name']);
            $phone = trim($row['phone'] ?? '');
            $scheduling_role = trim($row['scheduling_role'] ?? '');
            $categories = trim($row['categories'] ?? '');


            // use Below fields during import from \\192.168.0.11\project-status\SMGLMS\CopperCoreLearning\importusers\second
            // $name = trim($row['name'] ?? '');

            // $firstname = '';
            // $lastname = '';

            // if (!empty($name)) {
            //     $parts = array_map('trim', explode(',', $name));

            //     $lastname = $parts[0] ?? '';
            //     $firstname = $parts[1] ?? '';
            // }


            $job_code_description = trim($row['job_code_description'] ?? '');
            $dept_description = trim($row['dept_description'] ?? '');
            $work_location = trim($row['work_location'] ?? '');
            $group = trim($row['group'] ?? '');
            $company = trim($row['company'] ?? '');


            if (empty($empl_id) && empty($email) && empty($firstname) && empty($lastname)) {
                continue;
            }

            //increment row count
            $this->totalCount++;


            if (empty($empl_id)) {
                $skipReason[] = "<span>The payroll Id field is required but was not provided</span>";
            } else {
                if (User::where('payroll_id', $empl_id)->exists()) {
                    $message = "<strong>Duplicate entry:</strong> <span>This payroll Id already exists in the database.";
                    if ($work_location && $dept_description) {

                        if ($work_location == 'Hayden Smelter' || $work_location == 'Hayden Concentrator') {
                            $work_location = 'Asarco Hayden Complex';
                        }

                        $primaryLoc = TrainingLocation::firstOrCreate(
                            ['title' => $work_location, 'is_primary' => 1],
                            ['capacity' => 0, 'status' => 1, 'created_by' => Auth::id()]
                        );

                        $dept = Department::firstOrCreate(
                            [
                                'title' => $dept_description,
                                'primary_location_id' => $primaryLoc->id
                            ],
                            ['status' => 1, 'created_by' => Auth::id()],
                        );

                        $dept_id = $dept->id;

                        User::where('payroll_id', $empl_id)->update([
                            'dept_id' => $dept_id ?? null,
                            'primary_location_id' => $primaryLoc?->id ?? null,
                            'imported' => 2,
                        ]);

                        $message .= " New Department and Location have been added.";
                    }

                    $message .= "</span>";

                    $skipReason[] = $message;
                }
            }

            if (in_array($employee_type, ['S', '', 'I'])) {
                if (empty($email)) {
                    $skipReason[] = "<span>The email field is required but was not provided</span>";
                }

                if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $skipReason[] = "<span>The email provided is not valid</span>";
                }

                //Check Email for already existing users
                if (!empty($email) && User::where('email', $email)->exists()) {
                    $skipReason[] = "<strong>Duplicate entry:</strong> <span>This email already exists in the database.</span>";
                }
            }

            if (empty($firstname)) {
                $skipReason[] = "<span>The first name field is required but was not provided</span>";
            }
            if (empty($lastname)) {
                $skipReason[] = "<span>The last name field is required but was not provided</span>";
            }

            if (!in_array($employee_type, ['S', '', 'H', 'C', 'I'])) {
                $skipReason[] = "<span>Invalid Empl Type. Allowed values are 'S' for Salaried Employees, 'H' for Hourly Employees, 'C' for External Contractors, 'I' for Internal Contractors, or leave it blank for External Contractors.</span>";
            }

            if (!empty($skipReason)) {
                $this->skippedRows[] = [
                    'row' => $row,
                    'reasons' => $skipReason
                ];
                continue;
            }

            $plainPassword = Str::random(10);
            $finalEmail = in_array(strtoupper($employee_type), ['S', 'C', 'I'])
                ? $email
                : strtolower('import' . '.' . 'test' . $empl_id . '@learner.com');
            $learner_type = $employee_type == 'S' ? 1 : ($employee_type == 'H' ? 2 : ($employee_type == 'C' ? 0 : ($employee_type == 'I' ? 3 : 0)));
            if ($work_location && $dept_description) {

                if ($work_location == 'Hayden Smelter' || $work_location == 'Hayden Concentrator') {
                    $work_location = 'Asarco Hayden Complex';
                }

                $primaryLoc = TrainingLocation::firstOrCreate(
                    ['title' => $work_location, 'is_primary' => 1],
                    ['capacity' => 0, 'status' => 1, 'created_by' => Auth::id()]
                );

                $dept = Department::firstOrCreate(
                    [
                        'title' => $dept_description,
                        'primary_location_id' => $primaryLoc->id
                    ],
                    ['status' => 1, 'created_by' => Auth::id()],
                );

                $dept_id = $dept->id;
            }

            if ($company) {
                $c = Company::firstOrCreate(
                    ['name' => $company],
                    ['status' => 1]
                );

                $company_id = $c->id;
            }



            $user = User::create([
                'payroll_id' => $empl_id,
                'dept_id' => $dept_id ?? null,
                'primary_location_id' => $primaryLoc?->id ?? null,
                'first_name' => $firstname,
                'last_name' =>  $lastname,
                'name' => $firstname . ' ' .  $lastname,
                'phone' => $phone,
                'company' => $company ?? null,
                'company_id' => $company_id ?? null,
                'job_title' => $job_code_description,
                'email' =>  $finalEmail,
                'password' => bcrypt($plainPassword),
                'status' => 1,
                'learner_type' => $learner_type,
                'email_verified_at' => now(),
                'created_by' => Auth::id(),
                'imported' => 1,
            ]);

            $user->assignRole('learner');

            if ($scheduling_role == "admin") {
                $user->assignRole('scheduling_admin');
            }
            if ($scheduling_role == "manager") {
                $user->assignRole('scheduling_manager');
            }
            if ($scheduling_role == "clerk") {
                $user->assignRole('scheduling_clerk');
            }

            // Check if the group exists
            if (!empty($row['group'])) {
                $groups = explode(',', $row['group']);
                foreach ($groups as $groupName) {
                    $groupName = trim($groupName);
                    $group = Group::where('name', $groupName)->first();

                    if ($group) {
                        // Insert the user into the group_users table only if the group exists
                        DB::table('group_users')->insert([
                            'group_id' => $group->id,
                            'user_id' => $user->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        // Log the skipped row if the group does not exist
                        $this->skippedRows[] = [
                            'row' => $row,
                            'reasons' => ["<span>The user was inserted successfully, but the group '{$row['group']}' does not exist.</span>"]
                        ];
                    }
                }
            }

            // Check if the category exists
            if ($categories) {
                $categories = explode(',', $categories);
                $categoryIds = [];
                foreach ($categories as $categoryName) {
                    $categoryName = trim($categoryName);
                    $category = Category::where('title', $categoryName)->first();

                    if ($category) {
                        CategoryConnection::firstOrCreate([
                            'category_id' => $category->id,
                            'ref_id' => $user->id,
                            'ref_type' => 3,
                        ]);
                    }
                    $categoryIds[] = $category->id;
                }
            }

            $this->successfulRows[] = $row;
            $this->successfulCount++;

            $this->createdUsers[] = [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ];
        }

        // if (!empty($this->createdUsers)) {
        //     SendBulkUserWelcomeJob::dispatch($this->createdUsers);
        // }

        // Save log to a text file
        // $this->saveLog();
    }

    public function getSummary()
    {
        return [
            'totalCount' => $this->totalCount,
            'successfulCount' => $this->successfulCount,
            'skippedRows' => $this->skippedRows
        ];
    }

    // private function saveLog()
    // {
    //     // Create log content
    //     $logContent = "Total Rows: {$this->totalCount}\n";
    //     $logContent .= "Successfully Inserted Rows: {$this->successfulCount}\n\n";

    //     $logContent .= "Inserted Rows:\n";
    //     foreach ($this->successfulRows as $successfulRow) {
    //         $logContent .= "First Name: {$successfulRow['first_name']}, Last Name: {$successfulRow['last_name']}, Group: {$successfulRow['group']},  Email: {$successfulRow['email']}\n";
    //     }

    //     $logContent .= "\nSkipped Rows:\n";
    //     foreach ($this->skippedRows as $skippedRow) {
    //         $logContent .= "Row Data: First Name: " . ($skippedRow['row']['first_name'] ?? 'N/A') . 
    //            ", Last Name: " . ($skippedRow['row']['last_name'] ?? 'N/A') . 
    //            ", Group: " . ($skippedRow['row']['group'] ?? 'N/A') . 
    //            ", Email: " . ($skippedRow['row']['email'] ?? 'N/A') . "\n";
    //         $logContent .= "Reason: " . implode(", ", $skippedRow['reasons']) . "\n\n";
    //     }

    //     // Define the file path in the public folder
    //     $filePath = 'ImportLogs/learner_import_' . now()->format('Y_m_d_H_i_s') . '.txt';

    //     // Save the log file in the storage/app/public directory
    //     Storage::disk('public')->put($filePath, $logContent);
    // }
}
