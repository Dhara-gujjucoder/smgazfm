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
        Schema::create('coworker_nominations', function (Blueprint $table) {
            $table->id();
            $table->string('nominee_name');
            $table->date('nomination_date')->nullable();

            $table->boolean('is_employee_of_the_month')->default(0);
            $table->boolean('is_leader_of_the_month')->default(0);
            $table->string('submission_month_year')->nullable();

            $table->boolean('emp_value_safety')->default(0);
            $table->boolean('emp_value_teamwork')->default(0);
            $table->boolean('emp_value_work_ethic')->default(0);
            $table->boolean('emp_value_initiative')->default(0);
            $table->boolean('emp_value_leadership')->default(0);

            $table->boolean('leader_goal_safety')->default(0);
            $table->boolean('leader_goal_environmental')->default(0);
            $table->boolean('leader_goal_human_capital')->default(0);
            $table->boolean('leader_goal_productivity')->default(0);
            $table->boolean('leader_goal_leadership')->default(0);

            $table->text('examples')->nullable();

            $table->string('hr_selected')->nullable();
            $table->date('hr_received_date')->nullable();
            $table->date('hr_reviewed_date')->nullable();
            $table->tinyInteger('status')->default(0)
                ->comment('0=Pending, 1=Accepted by HR');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coworker_nominations');
    }
};
