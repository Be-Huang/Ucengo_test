<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class HelperServiceProvider extends ServiceProvider
{
    protected $helpers = [
        'cx',
        'fc_fn',
        'menu_fn'
    ];
    
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        foreach( $this->helpers as $help ){
            // echo $help;
            $path = app_path('Helpers' . DIRECTORY_SEPARATOR . $help . '.php');
            if( file_exists( $path ) ){
                // echo $help;exit()
                require_once $path;
            }
        }
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
