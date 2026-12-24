<?php

use App\Models\User;
use App\Services\FocusTimer;
use App\Services\Reminders;
use App\Services\Urgency;
use App\Services\WorkloadCalculator;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    User::whereNotNull('timer')->each(fn ($u) => app(FocusTimer::class)->run($u));
})->everyMinute();
Schedule::call(function () {
    User::each(function ($u) {
        app(Urgency::class)->refresh($u);
        app(Reminders::class)->refresh($u, app(WorkloadCalculator::class)->weeks($u));
    });
})->everyMinute()->name('academic-alerts')->withoutOverlapping(5);
