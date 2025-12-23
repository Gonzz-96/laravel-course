<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jobs', function () {
    // return view(
    //     'jobs.index',
    // )->with('title', 'Available Jobs');
    $title = 'Available Jobs';
    $jobs = [
        'Web Developer',
        'Database Admin',
        'Software Engineer',
        'Systems Analyst',
    ];
    return view('jobs.index', compact('title', 'jobs'));
})->name('jobs');

Route::get('/jobs/create', function () {
    return view('jobs.create');
})->name('jobs');


// Route::get('/test', function () {
//     // return response('<h1>Hello world!</h1>', 200)
//     //     ->header('Content-Type', 'text/html');
//     return response()->json(['name' => 'John Doe'])
//         ->cookie('name', 'John Doe');
// });

// Route::get('/download', function () {
//     return response()->download(public_path('favicon.ico'));
// });

// Route::get('/read-cookie', function (Request $request) {
//     $cookieValue = $request->cookie('name');
//     return response()->json(['cookie' => $cookieValue]);
// });

// Route::get('/test', function (Request $request) {
//     return [
//         'method' => $request->method(),
//         'url' => $request->url(),
//         'path' => $request->path(),
//         'fullUrl' => $request->fullUrl(),
//         'ip' => $request->ip(),
//         'userAgent' => $request->userAgent(),
//         'headers' => $request->header(),
//     ];
// });


// Route::get('/users', function (Request $request) {
//     // 'input' method works in both forms and query parameters
//     return $request->has('name');
// });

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
