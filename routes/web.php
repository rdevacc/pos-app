<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Models\Supplier;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Area
|--------------------------------------------------------------------------
*/
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Inventory (Products, Categories, Customers)
    |--------------------------------------------------------------------------
    */
    Route::prefix('inventory')->group(function () {
       
        Route::get('products/data', [ProductController::class, 'data'])
            ->name('products.data');
        Route::resource('products', ProductController::class)->names([
            'index' => 'products.index',
            'create' => 'products.create',
            'store' => 'products.create-submit',
            'edit' => 'products.edit',
            'update' => 'products.edit-submit',
            'destroy' => 'products.delete',
        ]);

        Route::get('categories/data', [CategoryController::class, 'data'])
            ->name('categories.data');
        Route::resource('categories', CategoryController::class)->names([
            'index' => 'categories.index',
            'create' => 'categories.create',
            'store' => 'categories.create-submit',
            'edit' => 'categories.edit',
            'update' => 'categories.edit-submit',
            'destroy' => 'categories.delete',
        ]);

        Route::get('suppliers/data', [SupplierController::class, 'data'])
            ->name('suppliers.data');
        Route::resource('suppliers', SupplierController::class)->names([
            'index' => 'suppliers.index',
            'create' => 'suppliers.create',
            'store' => 'suppliers.create-submit',
            'edit' => 'suppliers.edit',
            'update' => 'suppliers.edit-submit',
            'destroy' => 'suppliers.delete',
        ]);
        
        Route::resource('customers', CustomerController::class)->names([
            'index' => 'customers.index',
            'create' => 'customers.create',
            'store' => 'customers.create-submit',
            'edit' => 'customers.edit',
            'update' => 'customers.edit-submit',
            'destroy' => 'customers.delete',
        ]);
    });

    /*
    |--------------------------------------------------------------------------
    | Transactions (POS)
    |--------------------------------------------------------------------------
    */
    Route::prefix('transactions')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/pos', [TransactionController::class, 'pos'])->name('transactions.pos');
        Route::post('/', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    });

    /*
    |--------------------------------------------------------------------------
    | Receivables (Hutang Piutang)
    |--------------------------------------------------------------------------
    */
    Route::prefix('receivables')->group(function () {
        Route::get('/', [ReceivableController::class, 'index'])->name('receivables.index');
        Route::post('/', [ReceivableController::class, 'store'])->name('receivables.store');
        Route::post('/{receivable}/pay', [ReceivableController::class, 'pay'])->name('receivables.pay');

    });

    /*
    |--------------------------------------------------------------------------
    | User Management
    |--------------------------------------------------------------------------
    */
    Route::prefix('management')->group(function () {

        Route::resource('users', UserController::class)->names([
            'index' => 'users.index',
            'create' => 'users.create',
            'store' => 'users.create-submit',
            'edit' => 'users.edit',
            'update' => 'users.edit-submit',
            'destroy' => 'users.delete',
        ]);

        Route::resource('roles', RoleController::class)->names([
            'index' => 'roles.index',
            'create' => 'roles.create',
            'store' => 'roles.create-submit',
            'edit' => 'roles.edit',
            'update' => 'roles.edit-submit',
            'destroy' => 'roles.delete',
        ]);

    });
