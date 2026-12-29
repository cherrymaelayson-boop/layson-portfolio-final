<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortfolioOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            !$request->user() ||
            $request->user()->email !== 'cherrymaeisawesome@gmail.com'
        ) {
            abort(403, 'You are not authorized to manage this portfolio.');
        }

        return $next($request);
    }
}