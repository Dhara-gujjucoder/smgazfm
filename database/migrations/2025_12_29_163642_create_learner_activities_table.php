<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('learner_activities', function (Blueprint $table) {
            $table->id();

            // Pagination marker: start / token
            $table->string('page_after', 100)
                  ->comment('start / pagination token');

            // All activity sessions for this page
            $table->json('activity_data')
                  ->comment('All sessions for this page');

            // Counters
            $table->unsignedInteger('total_learner')->default(0);
            $table->unsignedInteger('imported_learner')->default(0);

            // Status
            $table->boolean('status')->default(1);

            $table->timestamps();

            // Unique constraint
            $table->unique('page_after', 'uniq_page_after');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learner_activities');
    }
};
