<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RecurringSeriesTrainingExport implements FromArray, WithEvents
{
    protected Collection $meetings;

    /** @var array<int, Collection> */
    protected array $learnersByScheduleId;

    /** @var array<int> */
    protected array $headingRows = [];

    /** @var array<int> */
    protected array $metaEndRows = [];

    public function __construct(Collection $meetings, array $learnersByScheduleId)
    {
        $this->meetings = $meetings;
        $this->learnersByScheduleId = $learnersByScheduleId;
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->meetings->values() as $index => $training) {
            if ($index > 0) {
                for ($g = 0; $g < 5; $g++) {
                    $rows[] = [''];
                }
            }

            foreach ($this->metaRows($training) as $metaRow) {
                $rows[] = [$metaRow];
            }
            $this->metaEndRows[] = count($rows);

            /* Blank line between meta and table headings */
            $rows[] = [''];

            $rows[] = $this->tableHeadings();
            $this->headingRows[] = count($rows);

            $learners = $this->learnersByScheduleId[$training->id] ?? collect();
            foreach ($learners as $learner) {
                $rows[] = $this->mapLearner($learner);
            }
        }

        return $rows;
    }

    protected function metaRows($training): array
    {
        $instructors = $training->instructors
            ->map(fn ($instructor) => $instructor->name . ' (' . $instructor->email . ')')
            ->implode(', ');

        $locationLine = (int) $training->training_type === 1
            ? 'Online: ' . ($training->meeting_url ?? '')
            : 'Room: ' . ($training->location->title ?? '');

        return [
            'Class Schedule: ' . ($training->title ?? ''),
            'Description: ' . ($training->template->description ?? ''),
            'Class Primary Location: ' . ($training->location->parentLocation->title ?? ''),
            $locationLine,
            'Instructor(s): ' . ($instructors ?: '-'),  // TODO: Fix this                       
            'Class Name: ' . ($training->template->title ?? '-'),
            'Training Type: ' . ($training->template->training_types->title ?? '-'),
            'Date: ' . date('M d, Y', strtotime($training->scheduled_on)),
            'Time: ' . (date('h:i a', strtotime($training->scheduled_from)) . ' - ' . date('h:i a', strtotime($training->scheduled_to))),
            'Capacity: ' . ($training->scheduled_capacity ?? '0'),
            'Trainers: ' . ($training->learners()->count() ?? '0'),
            'Type: ' . ((int) $training->training_type === 1 ? 'Online' : 'Offline'),
            'Created by: ' . ($training->creator->name ?? ''),
            'Created Date: ' . date('M d, Y h:i A', strtotime($training->created_at)),
        ];
    }

    protected function tableHeadings(): array
    {
        return [
            'Payroll Id',
            'Name',
            'Learner Type',
            'Email',
            'Group',
            'Attendance Status',
            'Enrollment Type',
            'Attendance Taken By',
        ];
    }

    protected function mapLearner($row): array
    {
        $statusLabels = [
            1 => 'Pending',
            2 => 'Accepted',
            3 => 'Removed',
            4 => 'Self Enroll',
        ];

        $invitation_status = $statusLabels[$row->invitation_status] ?? '-';

        if ($invitation_status === 'Removed') {
            $attendance_status = 'Removed';
        } elseif ((int) $row->attendance_status === 2) {
            $attendance_status = 'Present';
        } else {
            $attendance_status = 'Not Present';
        }

        $is_self_enrolled = $row->is_self_enrolled;
        $is_mandatory_attend = $row->is_mandatory_attend;
        $invited_by = $row->invited_by;

        if ($invitation_status === 'Accepted' && (int) $is_self_enrolled === 1) {
            $status = 'Self Enroll';
        } elseif ((int) $is_mandatory_attend === 1) {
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
            $row->learners?->email ?? '-',
            $row->group->name ?? '-',
            $attendance_status,
            $status,
            $row->attendanceTakenBy->name ?? '-',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                foreach ($this->metaEndRows as $metaEnd) {
                    $metaStart = $metaEnd - 13;
                    if ($metaStart < 1) {
                        $metaStart = 1;
                    }
                    for ($i = $metaStart; $i <= $metaEnd; $i++) {
                        $sheet->mergeCells("A{$i}:D{$i}");
                    }
                    $sheet->getStyle("A{$metaStart}:A{$metaEnd}")->getFont()->setBold(true)->setSize(12);
                }

                foreach ($this->headingRows as $headingRow) {
                    $sheet->getStyle("A{$headingRow}:H{$headingRow}")->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'size' => 12,
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'color' => ['rgb' => 'D9EAD3'],
                        ],
                    ]);
                }
            },
        ];
    }
}
