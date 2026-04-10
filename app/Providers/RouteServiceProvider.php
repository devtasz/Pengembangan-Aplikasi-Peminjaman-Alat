<?php

namespace App\Providers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        // Explicit model bindings for custom primary keys
        Route::model('user', User::class);
        Route::bind('user', fn($value) => User::where('id_user', $value)->firstOrFail());
        Route::bind('kategori', fn($value) => Kategori::where('id_kategori', $value)->firstOrFail());
        Route::bind('alat', fn($value) => Alat::where('id_alat', $value)->firstOrFail());
        Route::bind('peminjaman', fn($value) => Peminjaman::where('id_peminjaman', $value)->firstOrFail());
        Route::bind('pengembalian', fn($value) => Pengembalian::where('id_pengembalian', $value)->firstOrFail());

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
