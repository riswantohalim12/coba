<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        if (! app()->runningInConsole()) {

            Gate::define('admin', function(User $user) {
                if($user->role === 'admin'){
                    return true;
                }
            });

            Gate::define('guru', function(User $user) {
                if($user->role === 'guru'){
                    return true;
                }
            });

            Gate::define('siswa', function(User $user) {
                if($user->role === 'siswa'){
                    return true;
                }
            });
        }
    }
}
