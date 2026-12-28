<?php

declare(strict_types=1);

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'index'])
    ->name('home');

Route::get('/kalender-akademik', [PortalController::class, 'index'])
    ->name('academic-calendar.index');

Route::get('/kalender-akademik/{academicEvent:slug}', [PortalController::class, 'show'])
    ->name('academic-calendar.show');
