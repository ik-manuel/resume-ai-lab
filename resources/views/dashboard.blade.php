@extends('layouts.app')
@section('title', 'Dashboard — Resume AI Lab')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Welcome back, {{ auth()->user()->name }}
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            {{ auth()->user()->planLabel() }} plan ·
            @if(auth()->user()->isUnlimited())
                Unlimited reviews
            @else
                {{ auth()->user()->remainingReviews() }} reviews remaining this month
            @endif
        </p>
    </div>
    <a href="{{ route('reviews.create') }}"
       class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold
              rounded-xl hover:bg-indigo-700 transition">
        + New Review
    </a>
</div>

{{-- Stats row --}}
<div class="grid grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Total Reviews</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-indigo-600">
            {{ $stats['completed'] }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Completed</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-green-600">
            {{ $stats['avg_score'] ? number_format($stats['avg_score'], 1) : '—' }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Avg Score</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 text-center">
        <div class="text-3xl font-bold text-amber-500">
            {{ $stats['best'] ?? '—' }}
        </div>
        <div class="text-xs text-gray-500 mt-1">Best Score</div>
    </div>
</div>

{{-- Score history chart --}}
@if($chartData->count() >= 2)
<div class="bg-white rounded-2xl border border-gray-200 p-6 mb-8">
    <h2 class="font-semibold text-gray-800 mb-4">Score History</h2>
    <div class="relative h-40">
        <canvas id="score-chart"></canvas>
    </div>
</div>
@endif

{{-- Review history --}}
<div class="bg-white rounded-2xl border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">Review History</h2>
        <span class="text-xs text-gray-400">{{ $reviews->count() }} total</span>
    </div>

    @if($reviews->isEmpty())
        <div class="p-12 text-center">
            <div class="text-4xl mb-3">📄</div>
            <p class="text-gray-500 text-sm">No reviews yet.</p>
            <a href="{{ route('reviews.create') }}"
               class="inline-block mt-3 text-indigo-600 text-sm hover:underline">
                Upload your first resume →
            </a>
        </div>
    @else
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Job Title
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Score
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Status
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                        Date
                    </th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($reviews as $review)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-800">
                            {{ $review->job_title ?: 'Untitled' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($review->overall_score)
                                <span class="font-semibold
                                    text-{{ $review->scoreColor() }}-600">
                                    {{ $review->overall_score }}/100
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                {{ $review->status->value === 'completed'
                                    ? 'bg-green-100 text-green-700'
                                    : ($review->status->value === 'failed'
                                        ? 'bg-red-100 text-red-700'
                                        : 'bg-yellow-100 text-yellow-700') }}">
                                {{ $review->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-xs">
                            {{ $review->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('reviews.show', $review) }}"
                               class="text-indigo-600 hover:underline text-xs">
                                View →
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@push('scripts')
@if($chartData->count() >= 2)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
    const data  = @json($chartData);
    const ctx   = document.getElementById('score-chart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels:   data.map(d => d.date),
            datasets: [{
                label:           'Score',
                data:            data.map(d => d.score),
                borderColor:     '#6366f1',
                backgroundColor: 'rgba(99,102,241,0.08)',
                borderWidth:     2,
                pointBackgroundColor: '#6366f1',
                pointRadius:     4,
                tension:         0.3,
                fill:            true,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    min: 0, max: 100,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 } }
                }
            }
        }
    });
})();
</script>
@endif
@endpush

@endsection