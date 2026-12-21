<?php

namespace App\Console\Commands;

use App\Models\TrainingSchedule;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SlugifyTrainingSchedules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:slugify-training-schedules';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating exact custom slugs and handling duplicates...');

        $count = 0;

        TrainingSchedule::chunkById(100, function ($schedules) use (&$count) {
            foreach ($schedules as $schedule) {
                // Clean the title string manually to preserve the time format exactly
                $cleanedTitle = str_replace([':', '(', ')'], ['-', '', ''], strtolower($schedule->title));
                $baseSlug = Str::slug($cleanedTitle);

                $slug = $baseSlug;

                // Loop to check if the slug already exists for a DIFFERENT record
                while (TrainingSchedule::where('slug', $slug)->where('id', '!=', $schedule->id)->exists()) {
                    $randomNumber = rand(10, 999);
                    $slug = "{$baseSlug}-{$randomNumber}";
                }

                $schedule->slug = $slug;
                $schedule->save();
                $count++;
            }
        });

        $this->info("Successfully updated {$count} training schedules with unique slugs!");
    }
}
