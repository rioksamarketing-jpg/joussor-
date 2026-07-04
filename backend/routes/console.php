<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('joussor:about', function () {
    $this->info('جسور للتدريب التعاوني API');
});
