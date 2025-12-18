use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ExpenseController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth']) // tambahkan middleware admin jika ada
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | PRODUCT MANAGEMENT
        |--------------------------------------------------------------------------
        */
        Route::resource('products', ProductController::class)
            ->except(['show']);

        // endpoint khusus update stok
        Route::patch('products/{product}/stock', 
            [ProductController::class, 'updateStock']
        )->name('products.stock');


        /*
        |--------------------------------------------------------------------------
        | EXPENSE MANAGEMENT (Pengeluaran Operasional / Produksi)
        |--------------------------------------------------------------------------
        */
        Route::resource('expenses', ExpenseController::class)
            ->except(['show']);
    });
