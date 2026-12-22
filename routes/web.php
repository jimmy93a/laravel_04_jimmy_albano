<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

Route::get('/about-us', [PublicController::class, 'aboutUs'])->name('about-us');

Route::get('/about-us/teachersDetail/{id}', [PublicController::class, 'aboutUsTeacherDetails'])->name('aboutUsTeacherDetails');

Route::get('/contacts', [PublicController::class, 'contacts'])->name('contacts');

Route::get('/services', [ArticleController::class, 'services'])->name('services');

Route::get('/articles/{id}', [ArticleController::class, 'articles'])->name('articles');




