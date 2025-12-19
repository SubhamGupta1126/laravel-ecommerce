<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\menucontroller;
use App\Http\Controllers\productcontroller;
use App\Http\Controllers\searchcontroller;
use App\Http\Controllers\cartcontroller;


Route::get('/',[menucontroller::class,'index']);
Route::get('/cart/view',[cartcontroller::class,'view']);
Route::get('/cart/remove/{id}',[cartcontroller::class,'remove'])->name('remove');

Route::get('/product/view/{productd}',[productcontroller::class,'view'])->name('productview');

Route::get('/cart/add/{id}',[cartcontroller::class,'add'])->name('cart.add');
Route::get('/search',[searchcontroller::class,'search']);
