<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




Route::middleware(['auth', 'role:admin,company-owner'])->group(function () {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard');


    Route::resource('jobs', JobController::class,);
    Route::patch('jobs/{id}/restore', [JobController::class, 'restore']);

    Route::resource('applications', ApplicationController::class);
    Route::patch('applications/{id}/restore', [ApplicationController::class, 'restore']);


    Route::get('/pdfview',[ApplicationController::class,'pdfview'])->name('pdfview');



});


Route::middleware(['auth', 'role:company-owner'])->group(function () {
    Route::resource('my-company', CompanyController::class,)->only(['show', 'edit', 'update']);

});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::patch('users/{id}/restore', [UserController::class, 'restore']);

    Route::resource('companies', CompanyController::class,);
    Route::patch('companies/{id}/restore', [CompanyController::class, 'restore']);

    Route::resource('categories', JobCategoryController::class);
    Route::patch('categories/{id}/restore', [JobCategoryController::class, 'restore']);


});

require __DIR__.'/auth.php';
