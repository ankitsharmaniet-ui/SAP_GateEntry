<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Cache;
use App\Services\SapService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Cache::forget('sap.session_id');

    app(SapService::class)->login();
})
    ->name('sap-session-refresh')
    ->withoutOverlapping()
    ->cron('*/25 * * * *');
