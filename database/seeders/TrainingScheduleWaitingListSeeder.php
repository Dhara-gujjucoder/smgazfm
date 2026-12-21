<?php

namespace Database\Seeders;

use App\Models\TrainingScheduleWaitingList;
use Illuminate\Database\Seeder;

class TrainingScheduleWaitingListSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            ['schedule_id' => 1, 'user_id' => 2159, 'position' => 1],
            ['schedule_id' => 2, 'user_id' => 2159, 'position' => 1],
            ['schedule_id' => 3, 'user_id' => 2159, 'position' => 1],
        ];

        foreach ($entries as $entry) {
            TrainingScheduleWaitingList::firstOrCreate(
                [
                    'schedule_id' => $entry['schedule_id'],
                    'user_id' => $entry['user_id'],
                ],
                [
                    'position' => $entry['position'],
                    'status' => 1,
                    'created_by' => 1,
                ]
            );
        }
    }
}
