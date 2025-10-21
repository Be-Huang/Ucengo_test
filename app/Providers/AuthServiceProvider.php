<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\Hashing\Hasher;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        // $this->registerPolicies();
        // require_once app_path(). '/Providers/FCoreEloquentUserProvider.php';
        
        $this->registerPolicies();
         \Auth::provider('fcore', function($app, $config){
            return new FCoreEloquentUserProvider($this->app['hash'], $config['model']);
        });

        //
    }
}
