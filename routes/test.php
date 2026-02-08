<?php


/*
 * Your work is to do the following:
 * 1. Request Token from {Given Url}
 * 2. Using the token - Perform the following actions
 * 3.
 */

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\FundController;
use App\Http\Controllers\InvestmentController;

Route::post('getToken', [AuthController::class, 'getToken'])->name('auth.get-token');
Route::get("investor/search", [InvestorController::class, 'search'])->name('investors.search');
Route::get("investor/create", [InvestorController::class, 'create'])->name('investors.create');
Route::post("investor", [InvestorController::class, 'store'])->name('investors.store');
Route::get("investor/{id}/edit", [InvestorController::class, 'edit'])->name('investors.edit');
Route::put("investor/{id}", [InvestorController::class, 'update'])->name('investors.update');
Route::get("investor/{id}", [InvestorController::class, 'show'])->name('investors.show');
Route::get("fund/{id}", [FundController::class, 'show'])->name('funds.show');
Route::get("investments/{id}", [InvestmentController::class, 'show'])->name('investments.show');
