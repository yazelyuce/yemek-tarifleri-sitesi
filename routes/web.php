<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

use App\Http\Controllers\RecipeController;

// Auth koruması altında (Giriş yapmayan göremez)
Route::middleware('auth')->group(function () {
    Route::resource('recipes', RecipeController::class);
});





Route::get('/', function () {
   return view('welcome');
})->name('home');

Route::get('/admin', function () {
   return view('admin.index');
})->name('admin_home');


use App\Models\Recipe;
Route::get('/home', function () {
    // Son eklenen 3 tarifi al (Yeni Tarifler)
    $newRecipes = Recipe::latest()->take(3)->get();

    // Rastgele 1 tane seç (Editörün Seçimi gibi davranacak)
    $featuredRecipe = Recipe::inRandomOrder()->first();

    return view('home', compact('newRecipes', 'featuredRecipe'));
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
