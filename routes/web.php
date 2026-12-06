<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ShoppingFuelController;
use App\Http\Controllers\SharedController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\ShoppingController;
use App\Http\Controllers\PriceHistoryController;
use App\Http\Controllers\FuelRecordController; 
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleReportController;
use App\Http\Controllers\ReceiptScanController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReceiptController;

use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Response;

// 検証用
Route::get('/test-image', function () {
    $image = Image::canvas(300, 200, '#ffcc00')->text('Hello Laravel', 150, 100, function ($font) {
        $font->file(public_path('fonts/OpenSans-Regular.ttf'));
        $font->size(24);
        $font->color('#333333');
        $font->align('center');
        $font->valign('center');
    });

    return $image->response('png');
});


Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/', fn () => redirect()->route('home'));
Route::post('/login', [LoginController::class, 'login']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/shopping-fuel', [ShoppingFuelController::class, 'store'])->name('shoppingFuel.store');
Route::get('/shopping-fuel/{id}', [ShoppingFuelController::class, 'show'])->name('shoppingFuel.show');
Route::put('/shopping-fuel/{id}', [ShoppingFuelController::class, 'update'])->name('shoppingFuel.update');
Route::delete('/shopping-fuel/{id}', [ShoppingFuelController::class, 'destroy'])->name('shoppingFuel.destroy');
Route::get('/shopping-fuel', [ShoppingFuelController::class, 'index']);

Route::get('/shared', [SharedController::class, 'index']);

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
Route::get('/register/confirm', [RegisterController::class, 'confirm']);

Route::get('/password-reset', [PasswordResetController::class, 'showRequestForm'])->name('password.reset');
Route::post('/password-reset', [PasswordResetController::class, 'sendResetLink'])->name('password.reset.send');

Route::get('/password-reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/password-reset/{token}', [PasswordResetController::class, 'resetPassword'])->name('password.reset.complete');

Route::get('/weather', [WeatherController::class, 'fetch'])->name('weather');

Route::middleware(['web'])->group(function () {
    Route::match(['get', 'post'], '/shopping-entry', [ShoppingController::class, 'entry'])->name('shopping.entry');
    Route::match(['get', 'post'], '/shopping-history', [ShoppingController::class, 'history'])->name('shopping.history');
    Route::post('/shopping-confirm', [ShoppingController::class, 'confirm'])->name('shopping.confirm');
    Route::get('/shopping-confirm/view', [ShoppingController::class, 'confirmView'])->name('shopping.confirm.view');
    Route::post('/shopping-store', [ShoppingController::class, 'store'])->name('shopping.store');
    Route::get('/shopping-clear', [ShoppingController::class, 'clear'])->name('shopping.clear');
    Route::get('/shopping-export', [ShoppingController::class, 'export'])->name('shopping.export');
});

Route::get('/price-history/{item}', [PriceHistoryController::class, 'show'])->name('price.history');
Route::get('/price-export/{itemName}', [PriceHistoryController::class, 'export'])->name('price.export');
Route::get('/price-history/{itemName}', [PriceHistoryController::class, 'show'])->name('price.show');
Route::get('/price-history-jump', function (Request $request) {
    $item = $request->query('item');    
    if (!$item) {
        return redirect()->back()->with('error', '商品名を入力してください');
    }

    return redirect()->route('price.history', ['item' => $item]);
})->name('price.history.jump');

Route::get('/fuel-entry', [FuelRecordController::class, 'create'])->name('fuel.entry');
Route::post('/fuel-store', [FuelRecordController::class, 'store'])->name('fuel.store');
Route::get('/fuel-history', [FuelRecordController::class, 'history'])->name('fuel.history');
Route::get('/fuel-export', [FuelRecordController::class, 'export'])->name('fuel.export');

Route::get('/vehicle-entry', [VehicleController::class, 'index'])->name('vehicle.index');
Route::post('/vehicle-entry', [VehicleController::class, 'store'])->name('vehicle.store');
Route::get('/vehicle-entry/{id}/edit', [VehicleController::class, 'edit'])->name('vehicle.edit');
Route::put('/vehicle-entry/{id}', [VehicleController::class, 'update'])->name('vehicle.update');
Route::delete('/vehicle-entry/{id}', [VehicleController::class, 'destroy'])->name('vehicle.destroy');
Route::get('/vehicle-report', [VehicleReportController::class, 'index'])->name('vehicle.report');

Route::get('/receipt-scan', [ReceiptScanController::class, 'scan'])->name('camera.start');
Route::post('/receipt-scan/store', [ReceiptScanController::class, 'store'])->name('receipt.store');
Route::post('/receipt-scan/confirm', [ReceiptScanController::class, 'confirm'])->name('receipt.confirm');

Route::get('/history', [HistoryController::class, 'search'])->name('history.search');

Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
Route::post('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
Route::post('/admin/delete/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

Route::get('/upload-receipt', [ReceiptController::class, 'showForm']);
Route::post('/upload-receipt', [ReceiptController::class, 'uploadImage']);