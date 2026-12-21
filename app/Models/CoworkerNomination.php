<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoworkerNomination extends Model
{
    protected $table = 'coworker_nominations';

    protected $fillable = [
        'nominee_name',
        'nomination_date',
        'is_employee_of_the_month',
        'is_leader_of_the_month',
        'submission_month_year',
        'emp_value_safety',
        'emp_value_teamwork',
        'emp_value_work_ethic',
        'emp_value_initiative',
        'emp_value_leadership',
        'leader_goal_safety',
        'leader_goal_environmental',
        'leader_goal_human_capital',
        'leader_goal_productivity',
        'leader_goal_leadership',
        'examples',
        'is_confirmed',
        'hr_selected',
        'hr_received_date',
        'hr_reviewed_date',
        'status',
        'pdf_path',
    ];

    protected $casts = [
        'nomination_date' => 'date',
        'hr_received_date' => 'date',
        'hr_reviewed_date' => 'date',
        'is_employee_of_the_month' => 'boolean',
        'is_leader_of_the_month' => 'boolean',
        'emp_value_safety' => 'boolean',
        'emp_value_teamwork' => 'boolean',
        'emp_value_work_ethic' => 'boolean',
        'emp_value_initiative' => 'boolean',
        'emp_value_leadership' => 'boolean',
        'leader_goal_safety' => 'boolean',
        'leader_goal_environmental' => 'boolean',
        'leader_goal_human_capital' => 'boolean',
        'leader_goal_productivity' => 'boolean',
        'leader_goal_leadership' => 'boolean',
        'is_confirmed' => 'boolean',
        'status' => 'integer',
    ];
}
