<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\CompanyController;
use App\Http\Controllers\Api\V1\DealController;
use App\Http\Controllers\Api\V1\DealStageController;
use App\Http\Controllers\Api\V1\TaskController;
use App\Http\Controllers\Api\V1\ActivityController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\UninstallController;
use App\Http\Controllers\Api\V1\UserController;

// API Version 1
Route::prefix('v1')->group(function () {

    Route::post('/login', [
        AuthController::class,
        'login',
    ]);

    Route::post('/login/token', [
        AuthController::class,
        'loginToken',
    ]);

    Route::post('/logout', [
        AuthController::class,
        'logout',
    ])->middleware('auth:sanctum');

    Route::get('/user', [
        AuthController::class,
        'user',
    ])->middleware('auth:sanctum');


    // User Management
    Route::post('/users/managers', [
        UserController::class,
        'storeManager',
    ])->middleware('auth:sanctum');

    Route::post('/users/employees', [
        UserController::class,
        'storeEmployee',
    ])->middleware('auth:sanctum');
    // User Management
    Route::get('/users', [
        UserController::class,
        'index',
    ])->middleware('auth:sanctum');

    Route::post('/users/managers', [
        UserController::class,
        'storeManager',
    ])->middleware('auth:sanctum');

    Route::post('/users/employees', [
        UserController::class,
        'storeEmployee',
    ])->middleware('auth:sanctum');


    // Uninstall CRM - tylko administrator
    Route::post('/uninstall', [
        UninstallController::class,
        'destroy',
    ])->middleware('auth:sanctum');


    // Contacts
    Route::get('/contacts/deleted', [
        ContactController::class,
        'deleted',
    ])->middleware('auth:sanctum');

    Route::post('/contacts/bulk-delete', [
        ContactController::class,
        'bulkDestroy',
    ])->middleware('auth:sanctum');

    Route::get('/contacts/{id}/activities', [
        ContactController::class,
        'activities',
    ])->middleware('auth:sanctum');

    Route::patch('/contacts/{contact}/restore', [
        ContactController::class,
        'restore',
    ])->middleware('auth:sanctum');

    Route::apiResource('contacts', ContactController::class)
        ->middleware('auth:sanctum');


    // Companies
    Route::get('/companies/deleted', [
        CompanyController::class,
        'deleted',
    ])->middleware('auth:sanctum');

    Route::post('/companies/bulk-delete', [
        CompanyController::class,
        'bulkDestroy',
    ])->middleware('auth:sanctum');

    Route::get('/companies/{id}/activities', [
        CompanyController::class,
        'activities',
    ])->middleware('auth:sanctum');

    Route::patch('/companies/{company}/restore', [
        CompanyController::class,
        'restore',
    ])->middleware('auth:sanctum');

    Route::apiResource('companies', CompanyController::class)
        ->middleware('auth:sanctum');


    // Deals
    Route::get('/deals/deleted', [
        DealController::class,
        'deleted',
    ])->middleware('auth:sanctum');

    Route::post('/deals/bulk-delete', [
        DealController::class,
        'bulkDestroy',
    ])->middleware('auth:sanctum');

    Route::get('/deals/{id}/activities', [
        DealController::class,
        'activities',
    ])->middleware('auth:sanctum');

    Route::patch('/deals/{deal}/restore', [
        DealController::class,
        'restore',
    ])->middleware('auth:sanctum');

    Route::apiResource('deals', DealController::class)
        ->middleware('auth:sanctum');

    Route::patch('/deals/{deal}/stage', [
        DealController::class,
        'updateStage',
    ])->middleware('auth:sanctum');


    // Deal Stages
    Route::apiResource('deal-stages', DealStageController::class)
        ->middleware('auth:sanctum');


    // Tasks
    Route::get('/tasks/deleted', [
        TaskController::class,
        'deleted',
    ])->middleware('auth:sanctum');

    Route::post('/tasks/bulk-delete', [
        TaskController::class,
        'bulkDestroy',
    ])->middleware('auth:sanctum');

    Route::get('/tasks/{id}/activities', [
        TaskController::class,
        'activities',
    ])->middleware('auth:sanctum');

    Route::patch('/tasks/{task}/restore', [
        TaskController::class,
        'restore',
    ])->middleware('auth:sanctum');

    Route::apiResource('tasks', TaskController::class)
        ->middleware('auth:sanctum');

    Route::patch('/tasks/{task}/complete', [
        TaskController::class,
        'complete',
    ])->middleware('auth:sanctum');


    // Activities
    Route::get('/activities', [
        ActivityController::class,
        'index',
    ])->middleware('auth:sanctum');

    Route::get('/activities/{id}', [
        ActivityController::class,
        'show',
    ])->middleware('auth:sanctum');


    // Search
    Route::get('/search', [
        SearchController::class,
        'search',
    ])->middleware('auth:sanctum');


    // Reports
    Route::get('/reports', [
        ReportController::class,
        'index',
    ])->middleware('auth:sanctum');

});
