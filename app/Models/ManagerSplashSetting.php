<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerSplashSetting extends Model
{
    protected $table = 'manager_splash_settings';

    protected $guarded = [];

    public function featurePoints()
    {
        return $this->hasMany(SplashWelcomeFeaturePoint::class, 'manager_splash_setting_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public static function getSettings(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }
}
