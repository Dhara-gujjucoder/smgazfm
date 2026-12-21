<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;


class TrainingExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $all_trainings;
    protected $filters;

    public function __construct($all_trainings, $filters = [])
    {
        $this->all_trainings = $all_trainings;
        $this->filters = $filters;
    }

    public function collection(): Enumerable
    {
        return $this->all_trainings;
    }


    public function map(mixed $row): array
    {
        $accepted = $row->learners()->where('invitation_status', 2)->count();
        $pending = $row->learners()->where('invitation_status', 1)->count();
        $decline = $row->learners()->where('invitation_status', 3)->count();

        /* ----------------------------------------
        1. MAIN STATUS LABELS
        ---------------------------------------- */
        $statusLabels = [
            1 => 'Scheduled',
            2 => 'Ongoing',
            3 => 'Overdue',
            4 => 'Cancelled',
            5 => 'Completed',
        ];

        /* ----------------------------------------
        2. TAG STATUS (Must Attend, Due)
        ---------------------------------------- */
        $tags = [];
        if ($row->required_to_attend == 1) {
            $tags[] = 'Must Attend';
        }
        $tagStatus = implode(', ', $tags);
        $status = $statusLabels[$row->status] ?? 'N/A';

        // Example due logic (scheduled_on + scheduled_to < now)
        if ($row->is_due == 1) {
            // $tags[] = 'Due';
            $status = 'Due';
        }

        $finalStatus = $tagStatus ? $status . ' (' . $tagStatus . ')' : $status;

        /* ----------------------------------------
        3. RETURN EXCEL ROW
        ---------------------------------------- */
        return [
            // $row->id,
            $row->title ?? '-',
            // $row->template->description ?? '-',
            $row->description ?? '-',
            $row->location->title ?? $row->meeting_url ?? '-',
            $row->template->title ?? '-',
            $row->template->training_types->title ?? '-',
            ((int) $row->is_recurring === 1 || !empty($row->parent_schedule_id))
                ? 'Recurring Schedule'
                : 'Single Schedule',
            date('M d, Y', strtotime($row->expiry_date)),
            date('M d, Y', strtotime($row->scheduled_on)),
            // $row->scheduled_from,
            // $row->scheduled_to,
            date('h:i a', strtotime($row->scheduled_from)),
            date('h:i a', strtotime($row->scheduled_to)),
            $row->scheduled_capacity > 0 ? $row->scheduled_capacity : '0',
            $row->learners()->count(),
            $accepted > 0 ? $accepted : '0',
            $pending > 0 ? $pending : '0',
            $decline > 0 ? $decline : '0',
            $finalStatus,
            $row->training_type == 1 ? 'Online' : 'Offline',
            $row->creator->name ?? '-',
            date('M d, Y h:i a', strtotime($row->created_at))
        ];
    }

    public function headings(): array
    {
        return [
            // 'ID',
            'Class Schedule',
            'Description',
            'Room',
            'Class Name',
            'Training Type',
            'Schedule Type',
            'Expiry Date',
            'Date',
            'Start Time',
            'End Time',
            'Capacity',
            'Trainers',
            'Accepted',
            'Pending',
            'Decline/Removed',
            'Status',
            'Type',
            'Created By',
            'Create Date'

        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A1:S1')->applyFromArray([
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
            }
        ];
    }
}
