<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Seller-only area of the user dashboard. */
class EnsureUserIsAuthor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAuthor()) {
            // Not an error for the visitor: send them to the page explaining how to become an author.
            return redirect()->route('author-application.show');
        }

        return $next($request);
    }
}
