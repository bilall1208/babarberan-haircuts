<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // @rp($angka) -> Rp25.000
        Blade::directive('rp', fn($expression) =>
        "<?php \$__n = ({$expression}); echo (\$__n < 0 ? '-' : '') . 'Rp' . number_format(abs(\$__n), 0, ',', '.'); ?>");
    }
}
