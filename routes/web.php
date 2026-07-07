<?php

use Illuminate\Support\Facades\Route;

// 1. Halaman welcome
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Halaman utama A Thousand Memories
// PERBAIKAN: Ubah name('home') menjadi name('chapter.memories')
Route::get('/halaman-selanjutnya', function () {
    return view('halaman-selanjutnya');
})->name('chapter.memories');

// 3. Chapter pertama
Route::get('/chapter-one', function () {
    return view('chapter-one');
})->name('chapter.one');

// 3. Chapter pertama
Route::get('/chapter-two', function () {
    return view('chapter-two');
})->name('chapter.two');

// 4. Chapter Final
// TAMBAHAN: Buat rute ini karena tombol di Blade kamu memanggil route('chapter.final')
Route::get('/final-letter', function () {
    return view('final-letter'); // Pastikan kamu membuat file final-letter.blade.php nantinya
})->name('chapter.final');
