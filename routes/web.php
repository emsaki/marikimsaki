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
    $submittedTooFast = $loadedAt === 0 || now()->timestamp - $loadedAt < 5;
    $containsBlockedPattern = function (?string $value): bool {
        if ($value === null || $value === '') {
            return false;
        }

        return preg_match('/(<\s*script|<\/?[a-z][\s\S]*>|(?:union\s+select)|(?:select\s+.+\s+from)|(?:insert\s+into)|(?:update\s+.+\s+set)|(?:delete\s+from)|(?:drop\s+table)|(?:--|#|\/\*)|(?:\bor\b\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+)|(?:\band\b\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+))/iu', $value) === 1;
    };
    $urlCount = function (string $value): int {
        return preg_match_all('/https?:\/\/|www\.|[a-z0-9-]+\.(com|net|org|info|biz|xyz|ru|cn)\b/iu', $value);
    };
    $input = [
        'name' => preg_replace('/\s+/', ' ', trim(strip_tags((string) $request->input('name')))),
        'email' => mb_strtolower(trim(strip_tags((string) $request->input('email')))),
        'subject' => preg_replace('/\s+/', ' ', trim(strip_tags((string) $request->input('subject')))),
        'message' => preg_replace('/[ \t]+/', ' ', trim(strip_tags((string) $request->input('message')))),
        'website' => trim((string) $request->input('website')),
    ];

    $validator = Validator::make($input, [
        'name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\pM\s.\'-]+$/u'],
        'email' => ['required', 'email:rfc', 'max:180'],
        'subject' => ['nullable', 'string', 'max:160', 'not_regex:/[\r\n]/'],
        'message' => ['required', 'string', 'min:10', 'max:3000'],
        'website' => ['prohibited'],
    ], [
        'website.prohibited' => 'Your message could not be sent.',
        'name.regex' => 'Please enter a valid name.',
        'subject.not_regex' => 'Please enter a valid subject.',
    ]);

    $validator->after(function ($validator) use ($submittedTooFast, $input, $containsBlockedPattern, $urlCount) {
        if ($submittedTooFast) {
            $validator->errors()->add('message', 'Please take a moment before sending your message.');
        }

        foreach (['name', 'email', 'subject', 'message'] as $field) {
            if ($containsBlockedPattern($input[$field] ?? null)) {
                $validator->errors()->add($field, 'Please remove unsafe or suspicious content.');
            }
        }

        if ($urlCount($input['message']) > 1 || $urlCount($input['subject']) > 0) {
            $validator->errors()->add('message', 'Please remove extra links from your message.');
        }

        if (preg_match('/(.)\1{8,}/u', $input['message']) === 1) {
            $validator->errors()->add('message', 'Please enter a clear message.');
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
