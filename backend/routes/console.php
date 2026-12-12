<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('luxora:status', function (): void {
    $this->info('LUXORA application console is available.');
})->purpose('Report LUXORA console availability');
