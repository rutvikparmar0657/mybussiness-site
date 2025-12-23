<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pagecontroller;


Route::get('/',[pagecontroller::class,'home']);
Route::get('/about',[pagecontroller::class,'about']);
Route::get('/contact',[pagecontroller::class,'contact']);
Route::get('/product',[pagecontroller::class,'product']);
Route::get('/login',[pagecontroller::class,'login']);
Route::get('/register',[pagecontroller::class,'register']);
Route::post('/contact',[pagecontroller::class,'store_contact'])->name('contacts.store');
Route::post('/login',[pagecontroller::class,'login_user'])->name('login.user');
Route::post('/register',[pagecontroller::class,'register_user'])->name('register.user');
Route::post('/logout',[pagecontroller::class,'logout'])->name('logout.user');

