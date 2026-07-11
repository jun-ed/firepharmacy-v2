<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allows only authenticated staff (admin / pharmacist / store_manager) to reach
 * the admin panel. Customers are turned away with 403.
 */
class EnsureStaff
{
    public function handle(Request $loRequest, Closure $next): Response
    {
        $loUser = $loRequest->user();
        abort_unless($loUser && $loUser->IsStaff(), 403);

        return $next($loRequest);
    }
}
