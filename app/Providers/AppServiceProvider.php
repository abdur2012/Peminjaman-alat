<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Auth\Access\Gate;
use App\Models\Fine;
use App\Models\Borrowing;
use App\Policies\FinePolicy;
use App\Policies\BorrowingPolicy;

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
    public function boot(Gate $gate): void
    {
        // Register policies
        $gate->policy(Fine::class, FinePolicy::class);
        $gate->policy(Borrowing::class, BorrowingPolicy::class);

        // Disable lazy loading untuk development (mencegah N+1 query)
        // Uncomment untuk production
        // \Illuminate\Database\Eloquent\Model::preventLazyLoading(! app()->isProduction());
    }
}
