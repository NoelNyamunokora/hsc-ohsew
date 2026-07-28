<?php

use Illuminate\Support\Facades\Schedule;

// Run the escalation check every 5 minutes
Schedule::command('incidents:escalate')->everyFiveMinutes();