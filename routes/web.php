<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jobs', function () {
    return '<h1>Available Jobs</h1>';
})->name('jobs');

Route::get('/test', function (Request $request) {
    return [
        'method' => $request->method(),
        'url' => $request->url(),
        'path' => $request->path(),
        'fullUrl' => $request->fullUrl(),
        'ip' => $request->ip(),
        'userAgent' => $request->userAgent(),
        'headers' => $request->header(),
    ];
});


Route::get('/users', function (Request $request) {
    // 'input' method works in both forms and query parameters
    return $request->has('name');
});

// Route::get('/posts/{id}', function (string $id) {
//     return 'Post ' . $id;
// })->whereAlpha('id');

// Route::get('/posts/{id}/comments/{commentId}', function (string $id, string $commentId) {
//     return 'Post ' . $id . ' Comment ' . $commentId;
// });

// handle different methods for same route
// Route::any('/submit', function () {
//     return 'Submitted';
// });

// Route::get('/test', function () {
//     $url = route('jobs');
//     return "<a href='$url'>Click Here</a>";
// });

// Route::get('/api/users', function () {
//     return [
//         'name' => 'John Doe',
//         'email' => 'john@gmail.com',
//     ];
// });
