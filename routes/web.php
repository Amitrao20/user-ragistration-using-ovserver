<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

// Route::get('/test-email', function () {

//     Mail::raw('Test email from Laravel', function ($message) {
//         $message->to('test@example.com')
//                 ->subject('Test Mail Amit Rao');
//     });

//     return "Email Sent";
// });

Route::get('/', function () {
    return view('welcome');
});
