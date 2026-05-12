<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResumeReview;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'total_users'        => User::count(),
                'total_reviews'      => ResumeReview::count(),
                'reviews_today'      => ResumeReview::whereBetween('created_at', [
                                            today()->startOfDay(),
                                            today()->endOfDay(),
                                        ])->count(),
                'reviews_this_month' => ResumeReview::whereBetween('created_at', [
                                            now()->startOfMonth(),
                                            now()->endOfMonth(),
                                        ])->count(),
                'failed_reviews'     => ResumeReview::where('status', 'failed')->count(),
                'avg_score' => round(
                    (float) ResumeReview::where('status', 'completed')->avg('overall_score'),
                    1
                ),
            ],
            'plans' => [
                'spark'  => User::where('plan', 'spark')->count(),
                'ignite' => User::where('plan', 'ignite')->count(),
                'forge'  => User::where('plan', 'forge')->count(),
            ],
            'recent_reviews' => ResumeReview::with('user')
                                            ->latest()
                                            ->take(10)
                                            ->get(),
        ]);
    }
}