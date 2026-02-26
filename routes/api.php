<?php

use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * Donor's listing
 */
Route::get('/donors', function (Request $request) {
    return Donor::all();
});

/**
 * Create new donor
 */
Route::post('/donors', function (Request $request) {

    $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'email' => 'sometimes|email|unique:donors,email',
        'phone' => 'sometimes|string|max:20',
    ]);
    $donor = Donor::create($validated);
    $donor->save();

    return $donor->toJson();
});

/**
 * Update an existing donor
 */
Route::patch('/donors/{id}', function (Request $request, $id) {
    $donor = Donor::findOrFail($id);
    $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'email' => 'sometimes|email|unique:donors,email,',
        'phone' => 'sometimes|string|max:20',
    ]);
    $donor->update($validated);
    return $donor->toJson();
});

/**
 * Get a donor by id
 */
Route::get('/donors/{id}', function (Request $request, $id) {
    $donor = Donor::findOrFail($id);
    return $donor->toJson();
});

/**
 * Delete a donor by id
 */
Route::delete('/donors/{id}', function (Request $request, $id) {
    $donor = Donor::findOrFail($id);
    $donor->delete();
    return response('', 204);
});
