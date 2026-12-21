<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class SingleTrainingExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithEvents
{
    protected $learner;
    protected $training;

    public function __construct($learner, $training)
    {
        // convert single object → collection
        $this->learner = $learner;
        $this->training = $training;
    }

    public function collection(): Enumerable
    {
        return $this->learner;
    }

    public function headings(): array
    {
        return [
            'Payroll Id',
            'Name',
            'Learner Type',
            'Email',
            'Group',
            // 'Invitation Status',
            'Attendance Status',
            'Enrollment Type',
            'Attendance Taken By',
        ];
    }


    public function map(mixed $row): array
    {

        $statusLabels = [
            1 => 'Pending',
            2 => 'Accepted',
            3 => 'Removed',
            4 => 'Self Enroll',
        ];

        $attendanceLabels = [
            1 => 'Pending',
            2 => 'Present',
            3 => 'Absent',
        ];
        // Get label from above array
        $invitation_status = $statusLabels[$row->invitation_status] ?? '-';
        if($invitation_status == "Removed"){
            $attendance_status = 'Removed';
        }else{
            $attendance_status = $attendanceLabels[$row->attendance_status] ?? '-';
        }
        $is_self_enrolled = $row->is_self_enrolled;
        $is_mandatory_attend = $row->is_mandatory_attend;
        $invited_by = $row->invited_by;

        if ($invitation_status == "Accepted" && $is_self_enrolled == 1) {
            $status = 'Self Enroll';
        } elseif ($is_mandatory_attend == 1) {
            $status = 'Mandatory Attendance';
        } elseif (!is_null($invited_by)) {
            $status = 'Invited';
        } else {
            $status = '-';
        }

        return [
            $row->learners?->payroll_id ?? '-',
            $row->learners?->name ?? '-',
            $row->learners?->learner_type_text,
            // $row->learners?->learner_type == 1 ? 'Employee' : ($row->learners?->learner_type == 0 ? 'External Contractor' : '-'),
            $row->learners?->email ?? '-',
            $row->group->name ?? '-',
            // $invitation_status,
            $attendance_status,
            $status,
            $row->attendanceTakenBy->name ?? '-',
        ];
    }
    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                // Move the entire sheet (headings + data) down 12 lines
                $event->sheet->getDelegate()->insertNewRowBefore(1, 14);
                // Add training details at the top
                $event->sheet->setCellValue('A1', 'Class Schedule: ' . ($this->training->title ?? ''));
                $event->sheet->setCellValue('A2', 'Description: ' . ($this->training->template->description ?? ''));
                $event->sheet->setCellValue('A3', 'Class Primary Location: ' . ($this->training->location->parentLocation->title ?? ''));
                if($this->training->training_type == 1)
                {
                    $event->sheet->setCellValue('A4', 'Online: ' . ($this->training->meeting_url ?? ''));
                }
                else{
                    $event->sheet->setCellValue('A4', 'Room: ' . ($this->training->location->title ?? ''));
                }
                $instructors = $this->training->instructors
                ->map(function ($instructor) {
                    return $instructor->name . ' (' . $instructor->email . ')';
                })
                ->implode(', ');
                $event->sheet->setCellValue('A5', 'Instructor(s): ' . ($instructors ?: '-'));
                $event->sheet->setCellValue('A6', 'Class Name: ' . ($this->training->template->title ?? '-'));
                $event->sheet->setCellValue('A7', 'Training Type: ' . ($this->training->template->training_types->title ?? '-'));
                $event->sheet->setCellValue('A8', 'Date: ' . date('M d, Y', strtotime($this->training->scheduled_on)));
                $event->sheet->setCellValue('A9', 'Time: ' . (date('h:i a', strtotime($this->training->scheduled_from)) . ' - ' . date('h:i a', strtotime($this->training->scheduled_to)) ?? ''));
                $event->sheet->setCellValue('A10', 'Capacity: ' . ($this->training->scheduled_capacity ?? '0'));
                $event->sheet->setCellValue('A11', 'Trainers: ' . ($this->training->learners()->count() ?? '0'));
                $event->sheet->setCellValue('A12', 'Type: ' . ($this->training->training_type == 1 ? 'Online' : 'Offline'));
                $event->sheet->setCellValue('A13', 'Created by: ' . ($this->training->creator->name ?? ''));
                $event->sheet->setCellValue('A14', 'Created Date: ' . date('M d, Y h:i A', strtotime($this->training->created_at)));

                for ($i = 1; $i <= 14; $i++) {
                    $event->sheet->mergeCells("A{$i}:D{$i}");
                }

                // Make them bold
                $event->sheet->getStyle('A1:A14')->getFont()->setBold(true)->setSize(12);

                // Shift headings down to row 13
                $event->sheet->getDelegate()->insertNewRowBefore(15, 1);



                // Make headings bold
                $event->sheet->getStyle('A16:H16')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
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
                //end

            }
        ];
    }

}
