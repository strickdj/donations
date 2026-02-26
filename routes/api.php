<?php

use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/donors', function (Request $request) {
    return Donor::all();
});

Route::post('/donors', function (Request $request) {

    $donor = new Donor;
    $donor->name = $request->name;
    $donor->email = $request->email;
    $donor->phone = $request->phone;
    $donor->save();

    return $donor->toJson();
});
