<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\AdminReportController;

/**
 * File: routes/web.php
 * Purpose: Registers all web routes for the application.
 * Use: These routes are loaded by the RouteServiceProvider within a group which
 * contains the "web" middleware group. Now create something great!
 */

/* =========================================================================
 * PUBLIC ROUTES (No Authentication Required)
 * ========================================================================= */

// Main entry point. DashboardController figures out if user is logged in and their role.
Route::get('/', [DashboardController::class, 'index']);

// Static view routes for documentation and testing
Route::get('/api-docs', function () {
    return view('api-docs');
})->name('api.docs');

Route::get('/sample-patch', function () {
    return view('sample-patch');
})->name('sample.patch');

/* =========================================================================
 * AUTHENTICATION ROUTES (Guest & Auth)
 * ========================================================================= */

// Login page & form submission
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Registration page & form submission
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Logout route (requires POST for security against CSRF attacks)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password reset routes (forgot password + reset token handling)
Route::get('/password/forgot', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

/* =========================================================================
 * AUTHENTICATED USER ROUTES
 * Middleware: 'auth' ensures only logged-in users can access these endpoints.
 * ========================================================================= */
Route::middleware('auth')->group(function () {
    
    // User Profile Management
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/edit', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Change password in profile settings (authenticated user)
    Route::get('/profile/password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/profile/password', [AuthController::class, 'updateChangePassword'])->name('password.change.post');
    
    // User Settings Management
    Route::get('/settings', [AuthController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [AuthController::class, 'updateSettings'])->name('settings.update');
    
    // Standard User Dashboard
    Route::get('/user/dashboard', [AuthController::class, 'userDashboard'])->name('user.dashboard');
    
    // Event Browsing & Joining (Accessible to all authenticated users)
    Route::get('/events', [EventController::class, 'index'])->name('events.index'); // List all events
    Route::get('/events/joined', [EventController::class, 'joined'])->name('events.joined'); // List user's joined events
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show'); // View single event details
    Route::get('/event/join', [EventController::class, 'join'])->name('event.join'); // Page to enter join code
    Route::post('/event/join', [EventController::class, 'joinEvent'])->name('event.join.post'); // Process joining an event

    /* =========================================================================
     * ADMINISTRATOR ROUTES
     * Middleware: 'admin' ensures only users with the 'admin' role can access.
     * (Nested inside 'auth' so they must be logged in AND be an admin)
     * ========================================================================= */
    Route::middleware('admin')->group(function () {
        
        // Admin Dashboard & Analytics
        Route::get('/admin/dashboard', [AuthController::class, 'managerDashboard'])->name('admin.dashboard');
        Route::get('/admin/events/analytics', [EventController::class, 'analytics'])->name('admin.events.analytics');
        
        // Admin Reports - Event filtering and CSV export
        Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
        Route::post('/admin/reports/filter', [AdminReportController::class, 'filter'])->name('admin.reports.filter');
        Route::post('/admin/reports/export-csv', [AdminReportController::class, 'exportCsv'])->name('admin.reports.export-csv');
        
        // Event Management (CRUD operations by Admin)
        Route::get('/admin/event/add', [EventController::class, 'add'])->name('admin.event.add');
        Route::post('/admin/event/add', [EventController::class, 'store'])->name('admin.event.store');
        Route::get('/admin/event/{event}/edit', [EventController::class, 'edit'])->name('admin.event.edit');
        Route::put('/admin/event/{event}', [EventController::class, 'update'])->name('admin.event.update');
        Route::delete('/admin/event/{event}', [EventController::class, 'destroy'])->name('admin.event.destroy');
        Route::delete('/admin/event/{event}/users/{user}', [EventController::class, 'removeUser'])->name('admin.event.remove-user');
        
        // --- Platform Control (Super Admin / Admin User Management) ---
        
        // Platform Control - Combined view (kept for backward compatibility)
        Route::get('/admin/platform-control', [PlatformController::class, 'index'])->name('admin.platform-control.index');
        
        // Manage Admins - Separate page to list and create admin users
        Route::get('/admin/manage-admins', [PlatformController::class, 'manageAdmins'])->name('admin.manage-admins.index');
        Route::get('/admin/manage-admins/create', [PlatformController::class, 'createAdmin'])->name('admin.manage-admins.create');
        Route::post('/admin/manage-admins', [PlatformController::class, 'storeAdmin'])->name('admin.manage-admins.store');
        
        // Manage Users - Separate page to list standard users
        Route::get('/admin/manage-users', [PlatformController::class, 'manageUsers'])->name('admin.manage-users.index');
        
        // Core User Management Actions (Edit, Update, Delete, Toggle Active/Inactive Status)
        Route::get('/admin/platform-control/users/{user}/edit', [PlatformController::class, 'edit'])->name('admin.platform-control.edit');
        Route::put('/admin/platform-control/users/{user}', [PlatformController::class, 'update'])->name('admin.platform-control.update');
        Route::delete('/admin/platform-control/users/{user}', [PlatformController::class, 'destroy'])->name('admin.platform-control.destroy');
        Route::patch('/admin/platform-control/users/{user}/toggle-status', [PlatformController::class, 'toggleStatus'])->name('admin.platform-control.toggle-status');
    });
});