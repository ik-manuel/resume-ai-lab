<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $reviews = $user->reviews()
            ->latest()
            ->get();

        // Data for score history chart
        // Last 10 completed reviews, oldest first
        $chartData = $user->reviews()
            ->where('status', 'completed')
            ->latest()
            ->take(10)
            ->get()
            ->reverse()
            ->values()
            ->map(fn($r) => [
                'date'  => $r->created_at->format('M d'),
                'score' => $r->overall_score,
                'id'    => $r->id,
            ]);

        return view('dashboard', [
            'user'      => $user,
            'reviews'   => $reviews,
            'chartData' => $chartData,
            'stats'     => [
                'total'     => $reviews->count(),
                'completed' => $reviews->where('status', 'completed')->count(),
                'avg_score' => round(
                    (float) $reviews->where('status', 'completed')->avg('overall_score'),
                    1
                ),
                'best'      => $reviews->where('status', 'completed')
                                       ->max('overall_score'),
            ],
        ]);
    }
}