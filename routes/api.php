<?php

use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales invalidas'], 401);
    }

    if (!$user->hasRole('repartidor')) {
        return response()->json(['message' => 'No autorizado'], 403);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user
    ]);
});

Route::middleware(['auth:sanctum', 'role:repartidor'])->group(function () {
    Route::get('/products', [\App\Http\Controllers\Api\ProductApiController::class, 'index']);
    Route::post('/deliveries/{id}/confirm', [DeliveryController::class, 'confirm']);
});
