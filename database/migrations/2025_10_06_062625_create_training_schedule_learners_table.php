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
        Schema::create('training_schedule_learners', function (Blueprint $table) {
            $table->id();
            $table->integer('schedule_id');
            $table->integer('template_id');
            $table->integer('user_id');
            $table->enum('invitation_status', ['1', '2', '3'])->default('1')->comment('1=pending, 2=accepted, 3=rejected');
            $table->enum('attendance_status', ['1', '2', '3'])->default('1')->comment('1=pending, 2=present, 3=absent');
            $table->integer('is_self_enrolled')->default(0)->comment('0=no, 1=yes');
            $table->integer('is_via_group')->default(0)->comment('0=no, 1=yes');
            $table->integer('group_id')->nullable(0);
            $table->longText('documents')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_schedule_learners');
    }
};
