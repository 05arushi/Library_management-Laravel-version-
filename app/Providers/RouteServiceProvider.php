<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Define the routes for your application.
     *
     * @return void
     */
    public function map(): void
    {
        // $this->mapApiRoutes();  


        // This loads routes/api.php
        // Remove the call to mapWebRoutes() here if you don't need it
    }

    /**
     * Define the "api" routes for the application.
     *
     * @return void
     */
    
    // protected function mapApiRoutes(): void
    // {
    //     Route::prefix('api')  
    //          ->middleware('api') 
    //          ->namespace($this->namespace) 
    //          ->group(base_path('routes/api.php'));  
    // }
}
