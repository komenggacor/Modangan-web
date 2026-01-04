<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\HistoryArticleController;
use App\Http\Controllers\Admin\KarcisController;
use App\Http\Controllers\Admin\MapsFooterController;
use App\Http\Controllers\Admin\TentPackageController;
use Illuminate\Support\Facades\Route;

// Laravel's auth middleware expects a route named "login" for redirects.
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::view('/', 'index');
Route::view('/index.html', 'index');

Route::prefix('admin')->group(function () {
    Route::redirect('/', '/admin/dashboard');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Backward-compatible admin URLs from the old static site
    Route::redirect('/login.html', '/admin/login');

    Route::middleware('auth')->group(function () {
        Route::redirect('/index.html', '/admin/dashboard');
        Route::redirect('/homepage.html', '/admin/homepage');
        Route::redirect('/karcis.html', '/admin/karcis');
        Route::redirect('/maps-footer.html', '/admin/maps-footer');
        Route::redirect('/sejarah.html', '/admin/sejarah');
        Route::redirect('/tenda.html', '/admin/tenda');
        Route::redirect('/galeri.html', '/admin/galeri');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/system-info', [DashboardController::class, 'systemInfo'])->name('admin.system-info');

        // Static admin pages migrated from HTML -> Blade
        Route::view('/homepage', 'admin.homepage')->name('admin.homepage');
        Route::get('/karcis', [KarcisController::class, 'edit'])->name('admin.karcis');
        Route::post('/karcis', [KarcisController::class, 'update'])->name('admin.karcis.update');
        Route::get('/maps-footer', [MapsFooterController::class, 'edit'])->name('admin.maps-footer');
        Route::post('/maps-footer', [MapsFooterController::class, 'update'])->name('admin.maps-footer.update');

        // Sejarah
        Route::get('/sejarah', [HistoryArticleController::class, 'index'])->name('admin.sejarah');
        Route::post('/sejarah', [HistoryArticleController::class, 'store'])->name('admin.sejarah.store');
        Route::put('/sejarah/{article}', [HistoryArticleController::class, 'update'])->name('admin.sejarah.update');
        Route::delete('/sejarah/{article}', [HistoryArticleController::class, 'destroy'])->name('admin.sejarah.destroy');

        // Paket Tenda
        Route::get('/tenda', [TentPackageController::class, 'index'])->name('admin.tenda');
        Route::post('/tenda', [TentPackageController::class, 'store'])->name('admin.tenda.store');
        Route::put('/tenda/{package}', [TentPackageController::class, 'update'])->name('admin.tenda.update');
        Route::delete('/tenda/{package}', [TentPackageController::class, 'destroy'])->name('admin.tenda.destroy');

        // Galeri
        Route::get('/galeri', [GalleryPhotoController::class, 'index'])->name('admin.galeri');
        Route::post('/galeri', [GalleryPhotoController::class, 'store'])->name('admin.galeri.store');
        Route::delete('/galeri/{photo}', [GalleryPhotoController::class, 'destroy'])->name('admin.galeri.destroy');
    });
});

Route::get('/{path}', function (string $path) {
    $path = ltrim($path, '/');

    // Prevent legacy resolver from exposing admin views without auth.
    if (str_starts_with($path, 'admin/')) {
        abort(404);
    }

    if ($path === '') {
        return view('index');
    }

    if (str_ends_with($path, '/')) {
        $path .= 'index.html';
    }

    if (!str_ends_with($path, '.html')) {
        abort(404);
    }

    $viewName = str_replace('/', '.', substr($path, 0, -5));

    if (view()->exists($viewName)) {
        return view($viewName);
    }

    abort(404);
})->where('path', '.*');
