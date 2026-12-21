<?php

namespace App\Providers;

use App\Models\EmailCredSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class DynamicMailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $smtpSetting = EmailCredSettings::first();
        
        $from_name = $smtpSetting->from_name ?? Config::get('services.sendgrid.from.name');
        $fromAddress = $smtpSetting->from_email ?? Config::get('services.sendgrid.from.address'); 
        $password = $smtpSetting->password ?? Config::get('services.sendgrid.api_key'); 
        // dd($from_name);

        Config::set('services.sendgrid.from.name', $from_name);
        Config::set('services.sendgrid.from.address', $fromAddress);
        Config::set('services.sendgrid.api_key', $password);


        // dd(Config::get('services.sendgrid.from.name'), Config::get('services.sendgrid.from.address'), Config::get('services.sendgrid.api_key'));
    }
}
