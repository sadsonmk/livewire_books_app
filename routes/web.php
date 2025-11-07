<?php


use App\Livewire\BookItem;
use App\Livewire\BookList;
use App\Livewire\BookShow;
use App\Livewire\CreatePost;
use Illuminate\Support\Facades\Route;

Route::get('/create', CreatePost::class);

Route::get('/books' , BookList::class);
Route::get('/show/{book}', BookShow::class);