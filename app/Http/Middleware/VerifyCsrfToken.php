<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     * Only payment gateway IPNs should be excluded as they come from external sources
     *
     * @var array<int, string>
     */
    protected $except = [
        'ipn*'  // Only payment gateway callbacks
    ];
}
