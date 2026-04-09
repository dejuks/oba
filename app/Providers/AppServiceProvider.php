<?php

namespace App\Providers;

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
        // Permission directives
        Blade::directive('can', function ($expression) {
            return "<?php if (auth()->check() && auth()->user()->hasPermission({$expression})): ?>";
        });
        
        Blade::directive('endcan', function () {
            return "<?php endif; ?>";
        });
        
        Blade::directive('cannot', function ($expression) {
            return "<?php if (!auth()->check() || !auth()->user()->hasPermission({$expression})): ?>";
        });
        
        Blade::directive('endcannot', function () {
            return "<?php endif; ?>";
        });
        
        Blade::directive('role', function ($expression) {
            return "<?php if (auth()->check() && auth()->user()->role && auth()->user()->role->name === {$expression}): ?>";
        });
        
        Blade::directive('endrole', function () {
            return "<?php endif; ?>";
        });
        
        Blade::directive('anyrole', function ($expression) {
            return "<?php if (auth()->check() && auth()->user()->role && in_array(auth()->user()->role->name, {$expression})): ?>";
        });
        
        Blade::directive('endanyrole', function () {
            return "<?php endif; ?>";
        });
    }
}
