<?php

namespace App\Http;

class Kernel
{
    /**
     * The application's route middleware.
     */
    protected $routeMiddleware = [
        'auth.admin' => \App\Http\Middleware\AdminAuth::class,
    ];
    
    /**
     * Get the route middleware.
     */
    public function getRouteMiddleware()
    {
        return $this->routeMiddleware;
    }
}
