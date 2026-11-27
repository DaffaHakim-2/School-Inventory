<?php

namespace App\Providers;

use App\Support\Format;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Format angka Indonesia.
        Blade::directive('formatNumber', function ($expression) {
            return "<?php echo \\App\\Support\\Format::number($expression); ?>";
        });

        // Format tanggal Indonesia.
        Blade::directive('formatDate', function ($expression) {
            return "<?php echo \\App\\Support\\Format::date($expression); ?>";
        });

        // Format tanggal dan waktu Indonesia.
        Blade::directive('formatDateTime', function ($expression) {
            return "<?php echo \\App\\Support\\Format::dateTime($expression); ?>";
        });
    }
}
