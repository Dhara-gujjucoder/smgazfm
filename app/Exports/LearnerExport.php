<?php

namespace App\Exports;

use App\Models\User;
use App\Models\TrainingScheduleLearner;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LearnerExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $learners;

    public function __construct($learners)
    {
        $this->learners = $learners;
    }

    public function collection(): Enumerable
    {
        return $this->learners;
    }

    public function headings(): array
    {
        return [
            'Payroll Id',
            'Learner Name',
            'Learner Type',
            'Email',
            'Groups',
            'Total Trainings',
            'Scheduled',
            'Completed',
            'Canceled',
            // 'Due Trainings',
        ];
    }

    public function map(mixed $row): array
    {
        $learner = User::where('id', $row->id)->first();

        /**** ===== Counts ===== ****/
        $total = TrainingScheduleLearner::where('user_id', $row->id)
            ->whereHas('schedule', fn ($q) => $q->visibleTo())
            ->count();

        $scheduled = TrainingScheduleLearner::where('user_id', $row->id)
            ->whereHas('schedule', fn($q) => $q->visibleTo()->where('status', 1))
            ->count();

        $completed = TrainingScheduleLearner::where('user_id', $row->id)
            ->whereHas('schedule', fn($q) => $q->visibleTo()->where('status', 5))
            ->count();

        $canceled = TrainingScheduleLearner::where('user_id', $row->id)
            ->whereHas('schedule', fn($q) => $q->visibleTo()->where('status', 4))
            ->count();

        $due = TrainingScheduleLearner::where('user_id', $row->id)
            ->whereHas('schedule', function ($q) {
                $q->visibleTo()->whereNotIn('status', [4, 5])->whereRaw("STR_TO_DATE(CONCAT(scheduled_on,' ',scheduled_to), '%Y-%m-%d %H:%i:%s') < NOW()");
            })
            ->count();

        // $mustAttend = TrainingScheduleLearner::where('user_id', $row->id)
        //     ->whereHas('schedule', fn($q) => $q->where('required_to_attend', 1))
        //     ->count();
        // $accepted > 0 ? $accepted : '0',


        return
            [
                $learner->payroll_id ?? '-',
                $learner->name,
                $learner->learner_type_text,
                // $learner->email,
                $learner->learner_type != 2 ? $learner->email : '-',
                $learner->groups->pluck('name')->implode(', '),
                $total > 0 ? $total : '0',
                $scheduled > 0 ? $scheduled : '0',
                $completed > 0 ? $completed : '0',
                $canceled > 0 ? $canceled : '0',
                // $due > 0 ? $due : '0',
            ];
    }


    public function styles(Worksheet $sheet): ?array
    {
        // ==== Apply Header Style ====
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D9EAD3'], // header background color (light green)
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);



        return [];
    }

    // public function styles(Worksheet $sheet)
    // {
    //     return [
    //         1 => ['font' => ['bold' => true, 'size' => 12]],
    //     ];
    // }
}
