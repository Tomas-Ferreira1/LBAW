<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use App\Policies\ProfilePolicy;
use App\Policies\PostPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     */
    protected $policies = [
        Post::class => PostPolicy::class,
        User::class => ProfilePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Register model policies
        $this->registerPolicies();

        // Define a Gate for admin access
        Gate::define('access-admin', function ($user) {
            return (bool) $user->isadmin;
        });
    }
}
