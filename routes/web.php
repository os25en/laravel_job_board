<?php

use App\Http\Controllers\jobcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

 Route::get('/job', action : [jobcontroller::class,'index']);
 
 
 
 
 ?>