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
        Schema::table('training_schedules', function (Blueprint $table) {
            $table->tinyInteger('is_recurring')->default(0)->after('is_draft');
            $table->string('recurrence_pattern', 20)->nullable()->after('is_recurring')->comment('daily, weekly, monthly, yearly');
            $table->unsignedInteger('recurrence_interval')->nullable()->after('recurrence_pattern');
            $table->string('recurrence_days', 50)->nullable()->after('recurrence_interval')->comment('weekday 0=Sunday .. 6=Saturday (weekly/monthly pattern)');
            $table->string('recurrence_monthly_option', 10)->nullable()->after('recurrence_days')->comment('first, second, third, fourth, last (monthly ordinal weekday)');
            $table->string('recurrence_yearly_month_day', 5)->nullable()->after('recurrence_monthly_option')->comment('MM-DD (yearly pattern)');
            $table->date('recurrence_end_date')->nullable()->after('recurrence_yearly_month_day');
            $table->unsignedBigInteger('parent_schedule_id')->nullable()->index()->after('recurrence_end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            $table->dropColumn([
                'is_recurring',
                'recurrence_pattern',
                'recurrence_interval',
                'recurrence_days',
                'recurrence_monthly_option',
                'recurrence_yearly_month_day',
                'recurrence_end_date',
                'parent_schedule_id',
            ]);
        });
    }
};
