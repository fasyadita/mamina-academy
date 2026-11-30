<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssessmentController;
use Illuminate\Support\Facades\Route;

// Public Assessment Route
Route::get('/', [AssessmentController::class, 'index'])->name('home');
Route::post('/assessment/submit', [AssessmentController::class, 'store'])->name('assessment.submit');

// Admin CMS route
Route::get('/admin', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Business Type
    Route::post('/admin/business-types', [AdminController::class, 'storeBusinessType'])->name('admin.business-types.store');
    Route::put('/admin/business-types/{id}', [AdminController::class, 'updateBusinessType'])->name('admin.business-types.update');
    Route::delete('/admin/business-types/{id}', [AdminController::class, 'destroyBusinessType'])->name('admin.business-types.destroy');

    // CRUD Category Question
    Route::post('/admin/category-questions', [AdminController::class, 'storeCategoryQuestion'])->name('admin.category-questions.store');
    Route::put('/admin/category-questions/{id}', [AdminController::class, 'updateCategoryQuestion'])->name('admin.category-questions.update');
    Route::delete('/admin/category-questions/{id}', [AdminController::class, 'destroyCategoryQuestion'])->name('admin.category-questions.destroy');

    // CRUD Question
    Route::post('/admin/questions', [AdminController::class, 'storeQuestion'])->name('admin.questions.store');
    Route::put('/admin/questions/{id}', [AdminController::class, 'updateQuestion'])->name('admin.questions.update');
    Route::delete('/admin/questions/{id}', [AdminController::class, 'destroyQuestion'])->name('admin.questions.destroy');
});

require __DIR__.'/settings.php';

