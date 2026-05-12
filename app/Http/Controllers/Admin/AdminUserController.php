<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('reviews')
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function updatePlan(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => 'required|in:spark,ignite,forge',
        ]);

        $user->update(['plan' => $validated['plan']]);

        return back()->with(
            'success',
            "{$user->name}'s plan updated to {$user->planLabel()}."
        );
    }
}