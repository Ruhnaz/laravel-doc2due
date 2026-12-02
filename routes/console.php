<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::command('reminders:send')
    ->everyMinute()
    ->when(fn () => now()->hour === 18)
    ->withoutOverlapping();

Schedule::command('plans:expire')
    ->everyMinute()
    ->when(fn () => now()->hour === 18)
    ->withoutOverlapping();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
