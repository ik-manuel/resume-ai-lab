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
            $nextPlanText = $user->plan === 'spark' ? "Ignite or Forge" : 'Forge';

            return redirect()
                ->route('reviews.create')
                ->withInput()
                ->withErrors([
                    'limit' => "You have reached your {$plan} plan limit of " .
                               "{$limit} reviews this month. " .
                               "Upgrade to {$nextPlanText} for more reviews.",
                ]);
        }
        
        return $next($request);
    }
}
