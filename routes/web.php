<?php

use Illuminate\Support\Facades\Route;
use PhpParser\Builder\Function_;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\QuestionController;

Route::get('/matakuliahindex', [MatakuliahController::class, 'index']);
Route::get('/matakuliahcreate', [MatakuliahController::class, 'create']);
Route::get('/matakuliahstore', [MatakuliahController::class, 'store']);
Route::get('/matakuliahshow', [MatakuliahController::class, 'show']);
Route::get('/matakuliahedit', [MatakuliahController::class, 'edit']);
Route::get('/matakuliahupdate', [MatakuliahController::class, 'update']);
Route::get('/matakuliahdestroy', [MatakuliahController::class, 'destroy']);

Route::get(uri: '/matakuliah/show/{param1?}', action: [MatakuliahController::class, 'show']);
Route::post('question/store', [QuestionController::class, 'store']) ->name('question.store');
