<?php

use App\Jobs\ProcessDonation;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Donor;
use App\PaymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
})->middleware('auth:sanctum');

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
})->middleware('auth:sanctum');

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
})->middleware('auth:sanctum');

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
})->middleware('auth:sanctum');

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
})->middleware('auth:sanctum');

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
})->middleware('auth:sanctum');

/**
 * Create new donation
 */
Route::post('/donations', function (Request $request) {
    $validated = $request->validate([
        'donor_id' => 'required|exists:donors,id',
        'campaign_id' => 'nullable|exists:campaigns,id',
        'amount' => 'required|integer|min:1',
        'method' => ['required', Rule::enum(PaymentType::class)],
    ]);

    $donation = new Donation;
    $donation->amount = $validated['amount'];
    $donation->method = $validated['method'];
    $donation->donor()->associate($validated['donor_id']);

    if ($request->has('campaign_id')) {
        $campaign = Campaign::findOrFail($validated['campaign_id']);
        if (! $campaign->is_active) {
            throw ValidationException::withMessages([
                'campaign_id' => ['The campaign_id is not active.'],
            ]);
        }
        $donation->campaign()->associate($validated['campaign_id']);
    }

    $donation->save();

    ProcessDonation::dispatch($donation);

    return $donation->toJson();
})->middleware('auth:sanctum');

/**
 * Top 5 Donors in the last 30 days
 */
Route::get('/donors-top', function (Request $request) {
    $topDonors = DB::table('donations')
        ->join('donors', 'donors.id', '=', 'donations.donor_id')
        ->where('donations.received_at', '>=', now()->subDays(30))
        ->select(
            'donors.id',
            'donors.name',
            'donors.email',
            DB::raw('SUM(donations.amount) as total_donated_cents')
        )
        ->groupBy('donors.id')
        ->orderByDesc('total_donated_cents')
        ->limit(5)
        ->get();

    return $topDonors;
});

/**
 * Total donated by campaign
 */
Route::get('/total-by-campaign', function (Request $request) {
    $total = DB::table('donations')
        ->whereNotNull('donations.campaign_id')
        ->select(
            'donations.campaign_id',
            DB::raw('SUM(donations.amount) as total_donated_cents')
        )
        ->groupBy('donations.campaign_id')
        ->orderByDesc('total_donated_cents')
        ->limit(5)
        ->get();

    return $total;
});
