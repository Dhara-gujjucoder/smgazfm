<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SplashWelcomeFeaturePoint extends Model
{
    protected $table = 'splash_welcome_feature_points';

    protected $guarded = [];

    public function splashSetting()
    {
        return $this->belongsTo(ManagerSplashSetting::class, 'manager_splash_setting_id');
    }
}
