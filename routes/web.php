<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PhotoController;


Route::get('/244107020025', function () {
    return 'Selamat Datang';
});

Route::get('/user/{name}', function ($name) {
    return 'Nama Saya '.$name;
});

Route::get('/posts/{post}/comments/{comment}', function 
($postId, $commentId) {
    return 'Pos ke-'.$postId." isi komentar ke- ".$commentId;
});

Route::get('/articles/{id}', function ($Id) {
    return 'Halaman Artikel '.$Id;
});

Route::get('/user/{name?}', function ($name=null) {
    return 'Nama saya '.$name;
});

Route::get('/user/{name?}', function ($name='John') {
return 'Nama saya '.$name;
});

Route::get("/hello", [WelcomeController::class, "hello"]);

Route::resource('photos', PhotoController::class);

Route::resource('photos', PhotoController::class)->only([
    'index', 'show'
]);

Route::get('/greeting', function () {
    return view('hello', ['name' => 'Faiq']); 
});

Route::get('/greeting', function () {
return view('blog.hello', ['name' => 'Faiq']);
});

Route::get('/greeting', function () {
    return view('blog.hello', ['name' => 'Faiq']);
});

Route::get('/greeting', [WelcomeController::class, 'greeting']);