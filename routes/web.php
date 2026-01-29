<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\front\HomeController;
use Illuminate\Support\Facades\Route;
// wepsite 

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/{id}', [ProfileController::class,'index'])->name('profile.show');

});


Route::get('/', [HomeController::class,'index'])->name('index');
route::get('/policy',function(){
    return view('pages.policy');})->name('policy');

Route::get('/test22',function(){
    return view('profile.two_fac');
});

Route::get('/shop',[HomeController::class,'shop'])->name('shop');
Route::get('/single/{id}',[HomeController::class,'singleproduct'])->name('singleproduct');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
