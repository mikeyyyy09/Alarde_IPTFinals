<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User accessible routes (view only for events/venues, create registration)
    Route::get('events', [EventController::class, 'index'])->name('events.index');
    Route::get('venues', [VenueController::class, 'index'])->name('venues.index');
    Route::get('registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('registrations/create', [RegistrationController::class, 'create'])->name('registrations.create');
    Route::post('registrations', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('registrations/{registration}', [RegistrationController::class, 'show'])->name('registrations.show');
    Route::get('attendees', [AttendeeController::class, 'index'])->name('attendees.index');
    Route::get('attendees/create', [AttendeeController::class, 'create'])->name('attendees.create');
    Route::post('attendees', [AttendeeController::class, 'store'])->name('attendees.store');
    Route::get('attendees/{attendee}', [AttendeeController::class, 'show'])->name('attendees.show');
    Route::get('attendees/{attendee}/edit', [AttendeeController::class, 'edit'])->name('attendees.edit');
    Route::put('attendees/{attendee}', [AttendeeController::class, 'update'])->name('attendees.update');
    Route::delete('attendees/{attendee}', [AttendeeController::class, 'destroy'])->name('attendees.destroy');

    Route::post('registrations/{registration}/check-in', [CheckInController::class, 'checkIn'])->name('registrations.check-in');
    Route::post('registrations/{registration}/check-out', [CheckInController::class, 'checkOut'])->name('registrations.check-out');

    // Admin and Organizer only routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/pdf', [ReportController::class, 'downloadPdf'])->name('reports.pdf');
        Route::get('reports/event/{event}', [ReportController::class, 'eventReport'])->name('reports.event');
        Route::get('reports/event/{event}/pdf', [ReportController::class, 'eventReportPdf'])->name('reports.event.pdf');
    });

    // Full CRUD for events, venues, registrations (authorization handled in controllers)
    Route::get('events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('events', [EventController::class, 'store'])->name('events.store');
    Route::get('events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    Route::get('venues/create', [VenueController::class, 'create'])->name('venues.create');
    Route::post('venues', [VenueController::class, 'store'])->name('venues.store');
    Route::get('venues/{venue}', [VenueController::class, 'show'])->name('venues.show');
    Route::get('venues/{venue}/edit', [VenueController::class, 'edit'])->name('venues.edit');
    Route::put('venues/{venue}', [VenueController::class, 'update'])->name('venues.update');
    Route::delete('venues/{venue}', [VenueController::class, 'destroy'])->name('venues.destroy');

    Route::get('registrations/{registration}/edit', [RegistrationController::class, 'edit'])->name('registrations.edit');
    Route::put('registrations/{registration}', [RegistrationController::class, 'update'])->name('registrations.update');
    Route::delete('registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

require __DIR__.'/auth.php';