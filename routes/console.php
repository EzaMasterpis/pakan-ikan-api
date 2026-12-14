<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('feed:run-schedules')->everyMinute();
