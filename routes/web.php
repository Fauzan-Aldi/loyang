<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UnitTypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'pageTitle' => 'Home',
    ]);
})->name('home');

// Contact
Route::post('contacts', [ContactController::class, 'store'])->name('contacts.store');

Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

Route::middleware('auth')->group(function () {
    // ─── Open for ALL authenticated roles (pusat, cabang, kasir) ───
    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/image', [ProfileController::class, 'updateImage'])->name('profile.image');

    // POS & Carts (kasir, cabang, pusat)
    Route::get('pos', [CartController::class, 'index'])->name('carts.index');
    Route::post('carts/{productId}', [CartController::class, 'addToCart'])->name('carts.store');
    Route::put('carts/{cart}', [CartController::class, 'updateQuantity'])->name('carts.update');
    Route::delete('carts/{cart}', [CartController::class, 'delete'])->name('carts.delete');
    Route::delete('carts/delete/all', [CartController::class, 'deleteForUser'])->name('carts.delete.all');
    Route::put('carts/{cart}/increment', [CartController::class, 'incrementQuantity'])->name('carts.increment');
    Route::put('carts/{cart}/decrement', [CartController::class, 'decrementQuantity'])->name('carts.decrement');
    Route::put('carts/{cart}/toggle-size', [CartController::class, 'toggleSize'])->name('carts.toggle-size');

    // Orders (kasir, cabang, pusat)
    Route::apiResource('orders', OrderController::class);
    Route::put('orders/{order}/settle', [OrderController::class, 'settle'])->name('orders.settle');
    Route::put('orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');

    // Transactions (kasir read, cabang, pusat)
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Customer lookup (kasir, cabang, pusat)
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');

    // ─── Admin Pusat + Admin Cabang only ───
    Route::middleware('role:pusat,cabang')->group(function () {
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('unit-types', [UnitTypeController::class, 'index'])->name('unit-types.index');
        Route::get('suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::resource('products', ProductController::class);

        // Transfers
        Route::get('transfers', [TransferController::class, 'index'])->name('transfers.index');
        Route::post('transfers', [TransferController::class, 'store'])->name('transfers.store');
        Route::put('transfers/{transfer}/approve', [TransferController::class, 'approve'])->name('transfers.approve');
        Route::put('transfers/{transfer}/reject', [TransferController::class, 'reject'])->name('transfers.reject');

        // Stock History
        Route::get('stock-movements', [ProductController::class, 'stockMovementsHistory'])->name('products.stock-movements');

        // Settings
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // ─── Admin Pusat only ───
    Route::middleware('role:pusat')->group(function () {
        Route::resource('branches', BranchController::class);
        Route::resource('users', UserController::class)->except(['create', 'edit', 'show']);
    });
});

require __DIR__ . '/auth.php';
