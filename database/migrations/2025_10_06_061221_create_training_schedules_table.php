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
        Schema::create('training_schedules', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('template_id')->unsigned();
            $table->bigInteger('room_id')->unsigned();
            $table->longtext('description')->nullable();
            $table->dateTime('scheduled_from');
            $table->dateTime('scheduled_to');
            $table->enum('status', ['1', '2', '3', '4'])->default('1')->comment('1=Scheduled, 2=Ongoing, 3=Overdue, 4=Closed/Completed');
            $table->bigInteger('created_by')->unsigned();
            $table->dateTime('closed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_schedules');
    }
};
