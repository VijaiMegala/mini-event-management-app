<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Event Management API Routes
Route::prefix('events')->group(function () {
    // GET /api/events - List all upcoming events
    Route::get('/', [EventController::class, 'index']);
    
    // POST /api/events - Create a new event
    Route::post('/', [EventController::class, 'store']);
    
    // GET /api/events/{id} - Get specific event details
    Route::get('/{id}', [EventController::class, 'show']);
    
    // POST /api/events/{id}/register - Register an attendee for an event
    Route::post('/{id}/register', [EventController::class, 'register']);
    
    // GET /api/events/{id}/attendees - Get all attendees for an event
    Route::get('/{id}/attendees', [EventController::class, 'attendees']);
});
