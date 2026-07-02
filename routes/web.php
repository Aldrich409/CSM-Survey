<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\CsmForm;
use App\Livewire\Auth\Login;
use App\Livewire\AdminDashboard;
use App\Livewire\DepartmentManager;
use App\Livewire\TransactionManager;


Route::get('/', CsmForm::class);
Route::get('/survey/complete', function () {
    return view('survey-thankyou');
});


Route::get('/login', Login::class)->name('login');


Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');



Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboard::class);
    Route::get('/admin/departments', DepartmentManager::class);
    Route::get('/admin/transactions', TransactionManager::class);
});