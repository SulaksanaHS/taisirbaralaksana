<?php

use Illuminate\Support\Facades\Route;

// ============================================================
// HOME
// ============================================================
Route::get('/', function () {
    return view('home');
})->name('home');

// ============================================================
// ABOUT
// ============================================================
Route::get('/about', function () {
    return view('about');
})->name('about');

// ============================================================
// KATALOG PRODUK (with /services alias)
// ============================================================
Route::get('/katalog', function () {
    return view('services');
})->name('katalog');

Route::get('/services', function () {
    return view('services');
})->name('services');

// ============================================================
// INFORMASI & PROSES KUALITAS (with /projects alias)
// ============================================================
Route::get('/informasi', function () {
    return view('projects');
})->name('informasi');

Route::get('/projects', function () {
    return view('projects');
})->name('projects');

// ============================================================
// CONTACT
// ============================================================
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Handle contact form submission (redirected from home page too)
Route::post('/contact/send', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'nama'     => 'required|string|max:255',
        'email'    => 'required|email|max:255',
        'pesan'    => 'required|string|max:5000',
    ]);

    // In production, send email here. For now just redirect back.
    return redirect()->route('contact')->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan menghubungi Anda segera.');
})->name('contact.send');

// Also handle form from home page
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    return redirect()->route('home')->with('success', 'Pesan Anda berhasil dikirim!');
})->name('contact.home');
