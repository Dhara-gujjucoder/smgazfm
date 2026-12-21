<?php

namespace App\Imports;

use App\Models\Company;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CompaniesImport implements ToCollection, WithHeadingRow
{
    protected int $totalCount      = 0;
    protected int $successCount    = 0;
    protected array $duplicates    = [];

    public function collection(Collection $rows): void
    {
        // Existing company names (lowercased for case-insensitive check)
        $existing = Company::pluck('name')
            ->map(fn($n) => strtolower(trim($n)))
            ->flip()
            ->toArray();

        $seenInFile = [];

        foreach ($rows as $row) {
            $name = trim($row['supplier_name'] ?? '');

            if ($name === '') {
                continue;
            }

            $this->totalCount++;
            $lower = strtolower($name);

            // Duplicate: already in DB or already seen in this file
            if (isset($existing[$lower]) || isset($seenInFile[$lower])) {
                $this->duplicates[] = $name;
                continue;
            }

            Company::create([
                'name'       => $name,
                'status'     => 1,
                'verify'     => 1,
                'imported'   => 1,
                // 'created_by' => auth()->id(),
            ]);

            $seenInFile[$lower] = true;
            $this->successCount++;
        }
    }

    public function getSummary(): array
    {
        return [
            'totalCount'   => $this->totalCount,
            'successCount' => $this->successCount,
            'duplicates'   => $this->duplicates,
        ];
    }
}
