<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\CategoryConnection;
use App\Models\Course;
use App\Models\CourseVersion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CoursesImport implements ToModel, WithHeadingRow, WithChunkReading
{
    protected $categoryId;

    public function __construct($categoryId)
    {
        $this->categoryId = $categoryId;
    }

    public function model(array $row): Model|array|null
    {
        if (($row['learners'] ?? 0) <= 0) {
            return null;
        }

        return DB::transaction(function () use ($row) {



            // Prevent duplicate import
            $course = Course::firstOrNew([
                'articulate_courses_id' => $row['id']
            ]);

            if (! $course->exists) {
                $course->fill([
                    'slug' => Str::slug($row['title']) . '-' . uniqid(),
                    'certificate_id' => 1,
                    'certificate_status' => 1,
                    'title' => $row['title'],
                    'imported' => 1,
                    'created_by' => 1,
                ]);
            }

            $course->learners_count = $row['learners'];
            $course->save();
            // $course = Course::firstOrCreate(
            //     ['articulate_courses_id' => $row['id']],
            //     [
            //         'slug' => Str::slug($row['title']) . '-' . uniqid(),
            //         'certificate_id' => 1,
            //         'certificate_status' => 1,
            //         'title' => $row['title'],
            //         'imported' => 1,
            //         'created_by' => 1,
            //         'learners_count' => $row['learners'],
            //     ]
            // );

            // Only create version if new course
            if ($course->wasRecentlyCreated) {
                CourseVersion::create([
                    'course_id' => $course->id,
                    'version' => '1',
                    'is_latest' => true,
                ]);
                CategoryConnection::Create(
                    [
                        'ref_id'      => $course->id,
                        'category_id' => $this->categoryId,
                        'ref_type'    => 1, // 1 = course
                        'updated_at'  => now(),
                    ]
                );
            }

            return $course;
        });
    }

    public function chunkSize(): int
    {
        return 500; // important for large CSV
    }
}
