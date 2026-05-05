<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/projects', 'pages.projects')->name('projects');
Route::view('/blog', 'pages.blog')->name('blog');
Route::get('/contact', function () {
    session(['contact_form_loaded_at' => now()->timestamp]);

    return view('pages.contact');
})->name('contact');

Route::post('/contact', function (Request $request) {
    $loadedAt = (int) session('contact_form_loaded_at', 0);
    $submittedTooFast = $loadedAt === 0 || now()->timestamp - $loadedAt < 3;
    $input = [
        'name' => trim(strip_tags((string) $request->input('name'))),
        'email' => trim(strip_tags((string) $request->input('email'))),
        'subject' => trim(strip_tags((string) $request->input('subject'))),
        'message' => trim(strip_tags((string) $request->input('message'))),
        'website' => trim((string) $request->input('website')),
    ];

    $validator = Validator::make($input, [
        'name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\pM\s.\'-]+$/u'],
        'email' => ['required', 'email:rfc', 'max:180'],
        'subject' => ['nullable', 'string', 'max:160'],
        'message' => ['required', 'string', 'min:10', 'max:3000'],
        'website' => ['prohibited'],
    ], [
        'website.prohibited' => 'Your message could not be sent.',
        'name.regex' => 'Please enter a valid name.',
    ]);

    $validator->after(function ($validator) use ($submittedTooFast) {
        if ($submittedTooFast) {
            $validator->errors()->add('message', 'Please take a moment before sending your message.');
        }
    });

    $validated = $validator->validate();

    DB::table('contact_messages')->insert([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'subject' => $validated['subject'] ?? null,
        'message' => $validated['message'],
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $request->session()->forget('contact_form_loaded_at');

    return back()->with('status', 'Thanks, your message has been received.');
})->middleware('throttle:5,1')->name('contact.store');
