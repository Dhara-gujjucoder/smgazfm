<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_schedule_waiting_lists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('schedule_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('position');
            $table->tinyInteger('status')->default(1)->comment('1=Waiting, 2=Promoted, 3=Cancelled');
            $table->text('remarks')->nullable();
            $table->timestamp('promoted_at')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_schedule_waiting_lists');
    }
};
