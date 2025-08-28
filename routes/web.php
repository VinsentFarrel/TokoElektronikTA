<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WareHousesController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\MonthlyStockController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::post('/logout', function () {
    // Log the user out
    Auth::logout();
    return redirect()->route('welcome');
})->name('logout');

Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::resource('purchaseinvoice', PurchaseInvoiceController::class);
    Route::post('/purchaseinvoice/{id}/receive', [PurchaseInvoiceController::class, 'receive'])->name('purchaseinvoice.receive');
    Route::get('/purchaseinvoice/{id}/pdf', [PurchaseInvoiceController::class, 'downloadPDF'])->name('purchaseinvoice.pdf');
    Route::delete('/purchaseinvoice/{id}/cancel', [PurchaseInvoiceController::class, 'cancel'])->name('purchaseinvoice.cancel');
    Route::get('/supplier/{id}/products', [ProductController::class, 'getBySupplier']);
    Route::resource('supplier', SupplierController::class);
    Route::resource('warehouse', WareHousesController::class);
    Route::prefix('forecast')->group(function () {
        Route::get('/', [ForecastController::class, 'index'])->name('forecast.index');
        Route::get('/calculate', [ForecastController::class, 'calculate'])->name('forecast.calculate');
        Route::post('/calculate', [ForecastController::class, 'calculateProcess'])->name('forecast.calculate.process');
        Route::get('/{id}', [ForecastController::class, 'view'])->name('forecast.view');
        Route::delete('/{id}', [ForecastController::class, 'destroy'])->name('forecast.destroy');
    });
    Route::resource('monthlystock', MonthlyStockController::class);
    Route::resource('user', UserController::class);
    Route::get('/karyawan', [UserController::class, 'index'])->name('user.datakaryawan');
    Route::get('/product/{id}/serial/add', [App\Http\Controllers\SerialNumberController::class, 'create'])->name('serial.add');
    Route::post('/product/{id}/serial/store', [App\Http\Controllers\SerialNumberController::class, 'store'])->name('serial.store');
    Route::patch('/product/{id}/toggle-active', [ProductController::class, 'toggleActive'])->name('product.toggleActive');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('product', ProductController::class);
    Route::get('/products/search', [ProductController::class, 'search'])->name('product.search');
    Route::resource('category', CategoriesController::class);
    Route::resource('brand', BrandController::class);
    Route::resource('salesinvoice', SalesInvoiceController::class);
    Route::put('/salesinvoice/{id}/cancel', [SalesInvoiceController::class, 'cancel'])->name('salesinvoice.cancel');
    Route::get('/salesinvoice/{id}/pdf', [SalesInvoiceController::class, 'downloadPDF'])->name('salesinvoice.pdf');
    Route::resource('delivery', DeliveryController::class);
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/delete/{id}', [CartController::class, 'delete'])->name('cart.delete');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/cart/payment', [CartController::class, 'paymentForm'])->name('cart.payment.form');
    Route::post('/cart/payment/upload', [CartController::class, 'uploadPayment'])->name('cart.payment.upload');
});
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
