<?php

namespace App\Exports;

// use App\Models\User;
// use App\Models\TrainingScheduleLearner;

use App\Models\User;
use App\Models\Group;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SingleLearnerExport implements FromArray, WithEvents //, WithHeadings, WithStyles
{
    public $learner;
    public $scheduled;
    public $completed;
    public $canceled;


    public function __construct($learner, $type = null)
    {
        $this->learner = $learner;

        // dd($learner->training_schedules()->get());
        $this->scheduled = $learner->training_schedules()
            ->visibleTo()
            ->where('status', '1')
            // ->when($type === 'learner_profile', function ($query) {
            //     $query->where('training_schedule_learners.invitation_status', 2);
            // })
            ->with(['template', 'learners'])
            ->get();

        $this->completed = $learner->training_schedules()
            ->visibleTo()
            ->where('status', '5')
            // ->when($type === 'learner_profile', function ($query) {
            //     $query->where('training_schedule_learners.invitation_status', 2);
            // })
            ->with('template')
            ->get();

        $this->canceled = $learner->training_schedules()
            ->visibleTo()
            ->where('status', '4')
            // ->when($type === 'learner_profile', function ($query) {
            //     $query->where('training_schedule_learners.invitation_status', 2);
            // })
            ->with('template')
            ->get();
    }

    public function collection()
    {
        return $this->learner;
    }

    public function array(): array
    {
        $learnerStatusLabels = [
            1 => 'Pending',
            2 => 'Accepted',
            3 => 'Removed',
        ];

        $attendanceLabels = [
            1 => 'Pending',
            2 => 'Present',
            3 => 'Absent',
        ];

        return [
            ['Name: ' . ($this->learner->name ?? '')],
            ['Type: ' . ($this->learner->learner_type_text)],
            ['Payroll ID: ' . ($this->learner->payroll_id ?? '')],
            ['Company: ' . ($this->learner->company ?? '')],
            ['Groups: ' . ($this->learner->groups->pluck('name')->implode(', ') ?? '')],
            // ['Email: ' . ($this->learner->email ?? '')],
            $this->learner->learner_type != 2
                ? ['Email: ' . ($this->learner->email ?? '')]
                : [' '],
            [' '],
            [' '],
            // [' '],
            // ['Scheduled Trainings'],
            ['Class Schedule', 'Description', 'Room', 'Class Name', 'Training Type', 'Schedule Type', 'Date', 'Expiry Date', 'Time',  'Learner Status', 'Training Status', 'Attendance Status', 'Attendance Taken By'],
            ...$this->scheduled->map(fn($t) => [
                $t->title,
                $t->description,

                $t->location?->title ?? $t->meeting_url ?? '-',
                $t->template->title,
                $t->template->training_types->title,
                ((int) $t->is_recurring === 1 || !empty($t->parent_schedule_id))
                    ? 'Recurring Schedule'
                    : 'Single Schedule',
                date('M d, Y', strtotime($t->scheduled_on)),
                $t->expiry_date ? date('M d, Y', strtotime($t->expiry_date)) : '-',
                date('h:i a', strtotime($t->scheduled_from)) . ' - ' . date('h:i a', strtotime($t->scheduled_to)) ?? '',
                $learnerStatusLabels[$t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->invitation_status] ?? '-',
                'Scheduled',
                $attendanceLabels[$t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->attendance_status] ?? '-',
                User::find($t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->attendance_taken_by)->name ?? '-',
            ])->toArray(),
            // [' '],
            // [' '],
            // [' '],
            // ['Completed Trainings'],
            // ['Training Title', 'Description', 'Date', 'Time', 'Room', 'Learner Status', 'Training Status'],
            ...$this->completed->map(fn($t) => [
                $t->title,
                $t->description,
                $t->location?->title ?? '-',
                $t->template->title,
                $t->template->training_types->title,
                ((int) $t->is_recurring === 1 || !empty($t->parent_schedule_id))
                    ? 'Recurring Schedule'
                    : 'Single Schedule',
                date('M d, Y', strtotime($t->scheduled_on)),
                $t->expiry_date ? date('M d, Y', strtotime($t->expiry_date)) : '-',
                date('h:i a', strtotime($t->scheduled_from)) . ' - ' . date('h:i a', strtotime($t->scheduled_to)) ?? '',
                $learnerStatusLabels[$t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->invitation_status] ?? '-',
                'Completed',
                $attendanceLabels[$t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->attendance_status] ?? '-',
                User::find($t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->attendance_taken_by)->name ?? '-',
            ])->toArray(),
            // [' '],
            // [' '],
            // [' '],
            // ['Canceled Trainings'],
            // ['Training Title', 'Description', 'Date', 'Time', 'Room', 'Learner Status', 'Training Status'],
            ...$this->canceled->map(fn($t) => [
                $t->title,
                $t->description,
                $t->location?->title ?? '-',
                $t->template->title,
                $t->template->training_types->title,
                ((int) $t->is_recurring === 1 || !empty($t->parent_schedule_id))
                    ? 'Recurring Schedule'
                    : 'Single Schedule',
                date('M d, Y', strtotime($t->scheduled_on)),
                $t->expiry_date ? date('M d, Y', strtotime($t->expiry_date)) : '-',
                date('h:i a', strtotime($t->scheduled_from)) . ' - ' . date('h:i a', strtotime($t->scheduled_to)) ?? '',
                $learnerStatusLabels[$t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->invitation_status] ?? '-',
                'Canceled',

                $attendanceLabels[$t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->attendance_status] ?? '-',

                User::find($t->learners()->where('training_schedule_learners.user_id', $this->learner->id)->first()->pivot->attendance_taken_by)->name ?? '-',
            ])->toArray(),
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // base row
                $base = 9;

                // sections
                $scheduledStart = $base + 1;
                $scheduledEnd   = $scheduledStart + count($this->scheduled);

                $completedStart = $scheduledEnd + 3;
                $completedEnd   = $completedStart + count($this->completed);

                $canceledStart  = $completedEnd + 3;
                $canceledEnd    = $canceledStart + count($this->canceled);

                // bold rows
                $boldrows = [
                    $base,
                    // $scheduledStart,
                    // $completedStart,
                    // $canceledStart
                ];

                // apply bold
                foreach ($boldrows as $row) {
                    $event->sheet->getStyle("A{$row}:M{$row}")->applyFromArray([
                        'font' => [
                            'bold' => true
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'] // <-- Black border (change as needed)
                            ]
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'color' => ['rgb' => 'D9EAD3'], // light green background (same as screenshot)
                        ],
                    ]);
                }

                /***  Move the entire sheet (headings + data) down 6 lines ***/
                // $event->sheet->getDelegate()->insertNewRowBefore(1, 6);
                /***  Add training details at the top ***/
                // $event->sheet->setCellValue('A1', 'Learner Name: ' . ($this->learner->learners->name ?? ''));
                // $event->sheet->setCellValue('A2', 'Learner Type: ' . ($this->learner->learners->learner_type == 1 ? 'Employees' : 'External Contractor'));
                // $event->sheet->setCellValue('A3', 'Payroll ID: ' . ($this->learner->learners->payroll_id ?? ''));
                // $event->sheet->setCellValue('A4', 'Company: ' . ($this->learner->learners->company ?? ''));
                // $event->sheet->setCellValue('A5', 'Email: ' . ($this->learner->learners->email ?? ''));

                /***  Make them bold ***/
                $event->sheet->getStyle('A1:A6')->getFont()
                    ->setBold(true)
                    ->setSize(12);
                for ($i = 1; $i <= 6; $i++) {
                    $event->sheet->mergeCells("A{$i}:C{$i}");
                }


                /***  Shift headings down to row 8 ***/
                // $event->sheet->getDelegate()->insertNewRowBefore(7, 1);


                //A9 To F9 merge celse and center
                // $event->sheet->getStyle('A9:F9')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                // $event->sheet->mergeCells('A9:F9');
            }
        ];
    }
}
