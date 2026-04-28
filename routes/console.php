<?php

use Illuminate\Support\Facades\Schedule;

// Auto-expire booking yang belum dibayar tiap 5 menit
Schedule::command('bookings:expire')->everyFiveMinutes();
