<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SavedLinkController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (! auth()->attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $token = $request->user()->createToken('chrome-extension')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $request->user(),
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/saved-links', [SavedLinkController::class, 'store']);
    Route::get('/saved-links', [SavedLinkController::class, 'index']);
});
