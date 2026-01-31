<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\SkyliftController;

Route::get('/test', function () {
    return response()->json(['message' => 'API OK']);
});


// =============================
// ITEM ROUTE
// =============================
Route::get('items-export', [ItemController::class, 'export']);
Route::post('items-import', [ItemController::class, 'import']);
Route::apiResource('items', ItemController::class);
Route::put('/items', [ItemController::class, 'update']);
Route::delete('/items', [ItemController::class, 'destroy']);




// =============================
// SKYLIFT ROUTE
// =============================
Route::get('skylifts-export', [SkyliftController::class, 'export']);
Route::apiResource('skylifts', SkyliftController::class);
Route::post('skylifts-import', [SkyliftController::class, 'import']);
