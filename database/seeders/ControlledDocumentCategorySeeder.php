<?php

namespace Database\Seeders;

use App\Models\ControlledDocumentCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ControlledDocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Company Policies',
                'description' => 'Enterprise policies, codes and employment requirements.',
            ],
            [
                'name' => 'Safety & OIS',
                'description' => 'Safety standards, MSHA material and OIS-controlled guidance.',
            ],
            [
                'name' => 'Contractor Information',
                'description' => 'Site access, vendor requirements and contractor guidance.',
            ],
            [
                'name' => 'Forms & Templates',
                'description' => 'Current forms, controlled templates and printable records.',
            ],
            [
                'name' => 'Operating Procedures',
                'description' => 'SOPs, work instructions and operating reference material.',
            ],
            [
                'name' => 'Reference Material',
                'description' => 'Maps, manuals, charts and information available on demand.',
            ],
        ];

        $sortOrder = (int) ControlledDocumentCategory::max('sort_order');

        foreach ($categories as $category) {
            $existing = ControlledDocumentCategory::withTrashed()
                ->where('name', $category['name'])
                ->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update([
                    'description' => $category['description'],
                    'status' => 1,
                ]);
                continue;
            }

            $sortOrder++;
            $slug = Str::slug($category['name']) ?: 'category';
            $base = $slug;
            $i = 1;
            while (ControlledDocumentCategory::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }

            ControlledDocumentCategory::create([
                'name' => $category['name'],
                'slug' => $slug,
                'description' => $category['description'],
                'sort_order' => $sortOrder,
                'status' => 1,
            ]);
        }
    }
}
