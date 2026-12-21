<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CompletedSubjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $subjects = [
            "Introduction to Work Environment",
            "Hazard Recognition",
            "Emergency Medical Procedures",
            "H&S Aspects of Tasks Assigned",
            "Statutory Rights of Miners",
            "Self-Rescue & Respiratory Devices",
            "Transport & Communications Systems",
            "Roof/Ground Control & Ventilation",
            "Mine Map; Escapeways; Emergency Evacuation; Barricading",
            "Cleanup; Rock Dusting",
            "Mandatory Health & Safety Standards",
            "Authority & Responsibility of Supervisors & Miners Representatives",
            "Health",
            "Electrical Hazards",
            "First Aid",
            "Mine Gases",
            "Explosives",
            "Prevention of Accidents",
            "Other (Specify)",
        ];

        foreach ($subjects as $title) {
            DB::table('completed_subjects')->insert([
                'title' => $title,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
