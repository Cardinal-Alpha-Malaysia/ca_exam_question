<?php

use App\Http\Controllers\FundController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/instructions', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get("investors", [InvestorController::class, 'index'])->name('investors.index');
Route::get("funds", [FundController::class, 'index'])->name('funds.index');;
Route::get("investments", [InvestmentController::class, 'index'])->name('investments.index');
Route::get("graph", [GraphController::class, 'index'])->name('graph.index');
Route::get("graph/results", [GraphController::class, 'results'])->name('graph.results');
Route::get('/exam', [ExamController::class, 'index'])->name('exam.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/api/investor/{id}', [InvestorController::class, 'update'])->name('investors.update');
});

require __DIR__.'/auth.php';
