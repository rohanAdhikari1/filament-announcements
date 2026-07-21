<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Filament Announcements Routes
|--------------------------------------------------------------------------
|
| Public, signed endpoints (tracking pixels, dismiss/read/click callbacks)
| are registered here in a later phase, wrapped in the middleware defined
| under config('filament-announcements.routes.middleware').
|
*/

Route::prefix(config('filament-announcements.routes.prefix', 'filament-announcements'))
    ->middleware(config('filament-announcements.routes.middleware', ['web']))
    ->name('filament-announcements.')
    ->group(function (): void {
        //
    });
