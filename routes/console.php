<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('youtube:sync')->hourly();
Schedule::command('leads:recover')->everyFiveMinutes()->withoutOverlapping(10);
