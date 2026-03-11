<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\API\Auth\AuthenticateController;
use App\Http\Controllers\API\PointController;
use App\Http\Controllers\API\DinnerPollController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return [
        'success' => true,
        'version' => '1.0.0',
    ];
})->middleware('throttle:api');

Route::middleware(['throttle:api'])->as('api.')->group(function () {
    Route::get('/', function () {
        return [
            'version' => '1.0.0',
        ];
    })->name('root');

    Route::post('login', [AuthenticateController::class, 'login'])->name('user.login');

    Route::get('/artists/recommended', [ArtistController::class, 'recommended'])->name('artists.recommended');
});



Route::middleware(['auth:sanctum', 'throttle:api'])->as('api.')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->name('me');
    
    Route::middleware(['ability:ADMIN'])->as('admin.')->group(function () {
        Route::get('/admin/dashboard', function () {
            return response()->json(['message' => 'Welcome Admin']);
        })->name('dashboard');
    });

    Route::put('/artists/recommended', [ArtistController::class, 'updateRecommanded'])->name('artists.updateRecommended.alt');

    Route::get('points', [PointController::class, 'show'])->name('points.show');
    Route::post('points', [PointController::class, 'earn'])->name('points.earn');
    Route::put('points', [PointController::class, 'redeem'])->name('points.redeem');
});

Route::middleware(['throttle:api', 'auth:sanctum'])->as('api.')->group(function () {
    Route::apiResource('artists', ArtistController::class);
    Route::delete('revoke', [AuthenticateController::class, 'revoke'])->name('user.revoke');
});

Route::get('/orders', function () {
    // Token has the "check-status" or "place-orders" ability...
})->middleware(['auth:sanctum', 'ability:check-status,place-orders']);

Route::get('dinner-poll', [DinnerPollController::class, 'results'])->name('dinner-poll.results');
Route::post('dinner-poll', [DinnerPollController::class, 'vote'])->name('dinner-poll.vote');