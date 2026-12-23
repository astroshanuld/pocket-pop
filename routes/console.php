<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('planner:about', function () {
    $this->info('Finance Planner — track the little things!');
});
