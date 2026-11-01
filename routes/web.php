<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

use App\Livewire\Admin\Studio as AdminStudio;
use App\Livewire\Practice\CTestExercise;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('admin/studio', AdminStudio::class)->name('admin.studio');
    Route::get('practice/{passage}', CTestExercise::class)->name('practice.show');
});

require __DIR__.'/settings.php';
