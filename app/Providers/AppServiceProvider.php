<?php

namespace App\Providers;

use App\Contracts\TokenVerifiyInterface;
use App\Models\Task;
use App\Models\User;
use App\Policies\TaskPolicy;
use App\Servises\JWTVerifier;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            TokenVerifiyInterface::class,
            JWTVerifier::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::extend('admin', function ($app, $name, array $config) {
            $provider = Auth::createUserProvider($config['provider']);
        });

        Gate::define(
            'dashboard',
            function (User $user) {
                return $user->role === 'admin' ? Response::allow() : Response::deny('you must be a admin ');
            }
        );

        // Gate::guessPolicyNamesUsing(function (string $modelClass) {
        // Return the name of the policy class for the given model...
        // });
        // * this code is policy descovery

        // * maniually register polisies
        Gate::policy(Task::class,TaskPolicy::class);
    }
}
