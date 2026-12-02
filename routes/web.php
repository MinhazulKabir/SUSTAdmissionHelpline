<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AssociationController as AdminAssociationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmergencyInfoController as AdminEmergencyInfoController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\RestaurantController as AdminRestaurantController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\TransportationController as AdminTransportationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AssociationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\EmergencyController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\TransportationController;
use Illuminate\Support\Facades\Route;

// Public helpline routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/transportation', TransportationController::class)->name('transportation.index');
Route::get('/association', AssociationController::class)->name('associations.index');
Route::get('/hotel-information', HotelController::class)->name('hotels.index');
Route::get('/restaurant-information', RestaurantController::class)->name('restaurants.index');
Route::get('/emergency-information', EmergencyController::class)->name('emergency.index');
Route::get('/guide', [PageController::class, 'guide'])->name('guide');

// Authentication routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'createLinkRequest'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'storeLinkRequest'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'createReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'storeReset'])->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/change-password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::patch('/change-password', [PasswordController::class, 'update'])->name('password.change');
});

// Admin panel routes
Route::middleware(['auth', 'can:admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::redirect('/home', '/admin')->name('home');

        Route::resources([
            'roles' => AdminRoleController::class,
            'users' => AdminUserController::class,
            'transportations' => AdminTransportationController::class,
            'associations' => AdminAssociationController::class,
            'hotels' => AdminHotelController::class,
            'restaurants' => AdminRestaurantController::class,
            'emergency-infos' => AdminEmergencyInfoController::class,
        ]);

        $softDeletable = [
            'transportations' => [AdminTransportationController::class, 'transportation'],
            'associations' => [AdminAssociationController::class, 'association'],
            'hotels' => [AdminHotelController::class, 'hotel'],
            'restaurants' => [AdminRestaurantController::class, 'restaurant'],
            'emergency-infos' => [AdminEmergencyInfoController::class, 'emergency_info'],
        ];

        foreach ($softDeletable as $prefix => [$controller, $param]) {
            Route::post("{$prefix}/bulk-destroy", [$controller, 'bulkDestroy'])
                ->name("{$prefix}.bulk-destroy");

            Route::post("{$prefix}/{{$param}}/restore", [$controller, 'restore'])
                ->withTrashed()
                ->name("{$prefix}.restore");

            Route::delete("{$prefix}/{{$param}}/force-delete", [$controller, 'forceDelete'])
                ->withTrashed()
                ->name("{$prefix}.force-delete");
        }
    });
