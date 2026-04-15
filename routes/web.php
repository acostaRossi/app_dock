<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MqttController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/home', function () {
    return view('dashboard');
});

Route::get('dashboard', function () {
    return view('dashboard');
});

Route::get('profile', function () {
    return view('profile');
});

Route::post('profile', function () {
    return view('profile');
});

Route::post('/send-message', [MqttController::class, 'send']);
