<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CKEditorController;

Route::get('/', App\Livewire\Posts\Index::class)->name('posts.index');

Route::get('/create', App\Livewire\Posts\Create::class)->name('posts.create');

Route::get('/posts/{slug}', App\Livewire\Posts\Show::class)->name('posts.show');

Route::get('/welcome', function(){
    return view('welcome');
});

Route::post('/ckeditor/upload', [CKEditorController::class, 'upload'])->name('ckeditor.upload');