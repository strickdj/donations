<?php

use App\Models\Campaign;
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
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:donors,email',
        'phone' => 'nullable|string|max:20',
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

/**
 * Campaign's listing
 */
Route::get('/campaigns', function (Request $request) {
    return Campaign::all();
});

/**
 * Create new campaign
 */
Route::post('/campaigns', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'goal_amount' => 'required|numeric|min:1',
        'starts_at' => 'required|date|after_or_equal:today',
        'ends_at' => 'required|date|after:starts_at',
    ]);
    $campaign = Campaign::create($validated);
    $campaign->save();

    return $campaign->toJson();
});

/**
 * Update an existing campaign
 */
Route::patch('/campaigns/{id}', function (Request $request, $id) {
    $campaign = Campaign::findOrFail($id);
    $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'goal_amount' => 'sometimes|numeric|min:1',
        'starts_at' => 'sometimes|date|after_or_equal:today',
        'ends_at' => 'sometimes|date|after:starts_at',
    ]);
    $campaign->update($validated);

    return $campaign->toJson();
});

/**
 * Get a campaign by id
 */
Route::get('/campaigns/{id}', function (Request $request, $id) {
    $campaign = Campaign::findOrFail($id);

    return $campaign->toJson();
});

/**
 * Delete a campaign by id
 */
Route::delete('/campaigns/{id}', function (Request $request, $id) {
    $campaign = Campaign::findOrFail($id);
    $campaign->delete();

    return response('', 204);
});
