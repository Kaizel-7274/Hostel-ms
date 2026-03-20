<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    // FIX #13 — the original set $proxies = '*' which trusts every IP address
    // as a proxy. In production this lets any request spoof X-Forwarded-For,
    // X-Forwarded-Proto, and related headers, allowing attackers to fake HTTPS,
    // bypass IP-based rate limiting, and manipulate audit logs.
    //
    // Options:
    //   null        → trust no proxies (safe default for direct hosting)
    //   '127.0.0.1' → trust only localhost (e.g. Nginx on the same box)
    //   '10.0.0.0/8'→ trust a private subnet (e.g. AWS/GCP load balancer range)
    //   '*'         → trust all — only acceptable in fully controlled environments
    //
    // Set via APP_TRUSTED_PROXIES in your .env so the value can differ between
    // local, staging, and production without touching code.
    protected $proxies = null;

    protected $headers =
        Request::HEADER_X_FORWARDED_FOR    |
        Request::HEADER_X_FORWARDED_HOST   |
        Request::HEADER_X_FORWARDED_PORT   |
        Request::HEADER_X_FORWARDED_PROTO  |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}