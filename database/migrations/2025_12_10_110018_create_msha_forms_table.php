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
        Schema::create('msha_forms', function (Blueprint $table) {
            $table->id();


            $table->string('serial_number')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            // Checkboxes
            $table->boolean('annual_refresher')->default(false);
            $table->boolean('experienced_miner')->default(false);
            $table->boolean('hazard_training')->default(false);
            $table->boolean('new_task')->default(false);
            $table->boolean('new_miner')->default(false);
            $table->boolean('other_training')->default(false);
            $table->string('other_training_text')->nullable();

            // Other checkbox textarea
            $table->text('training_type')->nullable();

            // Radio fields
            $table->string('location')->nullable();
            $table->string('industry')->nullable();

            // Additional checkboxes
            $table->boolean('surface')->default(0);
            $table->boolean('construction')->default(0);
            $table->boolean('underground')->default(0);
            $table->boolean('shaft_slope')->default(0);

            // Date fields
            $table->date('training_requirements_completed_date')->nullable();

            // Training Not Completed checkbox
            $table->boolean('training_not_completed')->default(0);

            // Mine Info
            $table->string('mine_name')->nullable();
            $table->string('mine_id')->nullable();
            $table->text('location_of_training')->nullable();

            // Signatures & Dates
            $table->longText('trainer_sign')->nullable();
            $table->longText('msha_learner_sign')->nullable();
            $table->date('person_trained_date')->nullable();
            $table->string('live_photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('msha_forms');
    }
};
