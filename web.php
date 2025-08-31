<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EController;
use App\Http\Controllers\BController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Str;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/home',[EController::class,'index']);
Route::get('/h',[BController::class,'index']);
//Route::get('/students',[StudentController::class,'index']);
//Route::post('/students',[StudentController::class,'store']);
//Route::get('slug/{name}', fn($name) => Str::slug($name));
Route::get('/salary',[SalaryController::class,'index']);

?>