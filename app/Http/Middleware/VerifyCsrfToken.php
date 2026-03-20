<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URIs that should be excluded from CSRF verification.
     * Keep this empty unless you have a specific webhook endpoint
     * that cannot send a CSRF token.
     */
    protected $except = [
        //
    ];
}