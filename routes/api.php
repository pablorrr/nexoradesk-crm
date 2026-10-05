<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// API Version 1
Route::prefix('v1')->group(function () {

    // Auth routes
    Route::post('/register', [App\Http\Controllers\Api\V1\AuthController::class, 'register']);
    Route::post('/login', [App\Http\Controllers\Api\V1\AuthController::class, 'login']);

    Route::post('/logout', [App\Http\Controllers\Api\V1\AuthController::class, 'logout'])
        ->middleware('auth:sanctum');

    Route::get('/user', [App\Http\Controllers\Api\V1\AuthController::class, 'user'])
        ->middleware('auth:sanctum');

    // Contacts routes
    Route::get('/contacts/deleted', [
        App\Http\Controllers\Api\V1\ContactController::class,
        'deleted'
    ])->middleware('auth:sanctum');

    Route::post('/contacts/bulk-delete', [
        App\Http\Controllers\Api\V1\ContactController::class,
        'bulkDestroy'
    ])->middleware('auth:sanctum');

    Route::patch('/contacts/{contact}/restore', [
        App\Http\Controllers\Api\V1\ContactController::class,
        'restore'
    ])->middleware('auth:sanctum');

    Route::apiResource('contacts', App\Http\Controllers\Api\V1\ContactController::class)
        ->middleware('auth:sanctum');

    // Companies routes
    Route::get('/companies/deleted', [
        App\Http\Controllers\Api\V1\CompanyController::class,
        'deleted'
    ])->middleware('auth:sanctum');

    Route::post('/companies/bulk-delete', [
        App\Http\Controllers\Api\V1\CompanyController::class,
        'bulkDestroy'
    ])->middleware('auth:sanctum');

    Route::patch('/companies/{company}/restore', [
        App\Http\Controllers\Api\V1\CompanyController::class,
        'restore'
    ])->middleware('auth:sanctum');

    Route::apiResource('companies', App\Http\Controllers\Api\V1\CompanyController::class)
        ->middleware('auth:sanctum');

    // Deals routes
    Route::get('/deals/deleted', [
        App\Http\Controllers\Api\V1\DealController::class,
        'deleted'
    ])->middleware('auth:sanctum');

    Route::post('/deals/bulk-delete', [
        App\Http\Controllers\Api\V1\DealController::class,
        'bulkDestroy'
    ])->middleware('auth:sanctum');

    Route::patch('/deals/{deal}/restore', [
        App\Http\Controllers\Api\V1\DealController::class,
        'restore'
    ])->middleware('auth:sanctum');

    Route::apiResource('deals', App\Http\Controllers\Api\V1\DealController::class)
        ->middleware('auth:sanctum');

    Route::patch('/deals/{deal}/stage', [
        App\Http\Controllers\Api\V1\DealController::class,
        'updateStage'
    ])->middleware('auth:sanctum');

    // Deal Stages routes
    Route::apiResource('deal-stages', App\Http\Controllers\Api\V1\DealStageController::class)
        ->middleware('auth:sanctum');

    // Tasks routes
    Route::get('/tasks/deleted', [
        App\Http\Controllers\Api\V1\TaskController::class,
        'deleted'
    ])->middleware('auth:sanctum');

    Route::post('/tasks/bulk-delete', [
        App\Http\Controllers\Api\V1\TaskController::class,
        'bulkDestroy'
    ])->middleware('auth:sanctum');

    Route::patch('/tasks/{task}/restore', [
        App\Http\Controllers\Api\V1\TaskController::class,
        'restore'
    ])->middleware('auth:sanctum');

    Route::apiResource('tasks', App\Http\Controllers\Api\V1\TaskController::class)
        ->middleware('auth:sanctum');

    Route::patch('/tasks/{task}/complete', [
        App\Http\Controllers\Api\V1\TaskController::class,
        'complete'
    ])->middleware('auth:sanctum');

    // Activities routes
    Route::get('/activities', [
        App\Http\Controllers\Api\V1\ActivityController::class,
        'index'
    ])->middleware('auth:sanctum');

    Route::get('/activities/{id}', [
        App\Http\Controllers\Api\V1\ActivityController::class,
        'show'
    ])->middleware('auth:sanctum');

    // Search route
    Route::get('/search', [
        App\Http\Controllers\Api\V1\SearchController::class,
        'search'
    ])->middleware('auth:sanctum');
});
