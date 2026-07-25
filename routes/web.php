<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-mail', function () {
    Mail::raw('This is a test email from Laravel.', function ($message) {
        $message->to('rajkashyap2025@gmail.com')
                ->subject('Laravel Test Mail');
    });

    return 'Mail Sent!';
});