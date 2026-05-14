@extends('layouts.app')
@section('title', 'Admin — Resume AI Lab')

@section('content')

<div class="flex items-center justify-between mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
    <a href="{{ route('admin.users.index') }}"
       class="px-4 py-2 border border-gray-300 text-gray-700 text-sm
              rounded-lg hover:bg-gray-50 transition">
        Manage Users →
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-gray-900">
            {{ $stats['total_users'] }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Total Users</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-indigo-600">
            {{ $stats['reviews_today'] }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Reviews Today</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-blue-600">
            {{ $stats['reviews_this_month'] }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Reviews This Month</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-green-600">
            {{ $stats['avg_score'] ? number_format($stats['avg_score'], 1) : '—' }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Avg Score</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-red-600">
            {{ $stats['failed_reviews'] }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Failed Reviews</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-gray-900">
            {{ $stats['total_reviews'] }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Total Reviews</div>
    </div>
</div>

{{-- Plan distribution --}}
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-gray-50 rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-2xl font-bold text-gray-700">{{ $plans['spark'] }}</div>
        <div class="text-xs text-gray-500 mt-1">✨ Spark users</div>
    </div>
    <div class="bg-blue-50 rounded-2xl border border-blue-200 p-5 text-center">
        <div class="text-2xl font-bold text-blue-700">{{ $plans['ignite'] }}</div>
        <div class="text-xs text-blue-500 mt-1">🔥 Ignite users</div>
    </div>
    <div class="bg-purple-50 rounded-2xl border border-purple-200 p-5 text-center">
        <div class="text-2xl font-bold text-purple-700">{{ $plans['forge'] }}</div>
        <div class="text-xs text-purple-500 mt-1">⚒️ Forge users</div>
    </div>
</div>

{{-- Recent reviews --}}
<div class="bg-white rounded-2xl border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="font-semibold text-gray-800">Recent Reviews</h2>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">User</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Job Title</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Score</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Status</th>
                <th class="text-left px-6 py-3 text-gray-500 font-medium">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($recent_reviews as $review)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-3 text-gray-800">
                        {{ $review->user->name }}
                        <span class="text-xs text-gray-400 ml-1">
                            ({{ $review->user->planLabel() }})
                        </span>
                    </td>
                    <td class="px-6 py-3 text-gray-600">
                        {{ $review->job_title ?: 'Untitled' }}
                    </td>
                    <td class="px-6 py-3 font-semibold">
                        {{ $review->overall_score ?? '—' }}
                    </td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $review->status->value === 'completed'
                                ? 'bg-green-100 text-green-700'
                                : ($review->status->value === 'failed'
                                    ? 'bg-red-100 text-red-700'
                                    : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $review->status }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-gray-400 text-xs">
                        {{ $review->created_at->format('M d, g:ia') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection