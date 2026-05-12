<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUsageLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->hasReachedLimit()) {
            $limit = $user->monthlyLimit();
            $plan  = $user->planLabel();

            return redirect()
                ->route('reviews.create')
                ->withErrors([
                    'limit' => "You have reached your {$plan} plan limit of " .
                               "{$limit} reviews this month. " .
                               "Upgrade to Ignite or Forge for more reviews.",
                ]);
        }
        
        return $next($request);
    }
}
