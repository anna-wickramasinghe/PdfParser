<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PdfController;

Route::get('/', [MemberController::class, 'index'])->name('members.index');
Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
Route::post('/members', [MemberController::class, 'store'])->name('members.store');
Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

Route::get('/pdf/parse', [PdfController::class, 'showForm'])->name('pdf.form');
Route::post('/pdf/parse', [PdfController::class, 'parse'])->name('pdf.parse');

Route::get('/pdf/download-text/{path}', [PdfController::class, 'downloadText'])
    ->where('path', '.*') // allow nested paths
    ->name('pdf.downloadText');