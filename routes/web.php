use App\Http\Controllers\ReaksiController;

Route::match(['get','post'], '/reaksi', [ReaksiController::class, 'index']);
