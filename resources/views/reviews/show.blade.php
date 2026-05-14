@extends('layouts.app')
@section('title', 'Review Results — Resume AI Lab')

@section('content')

{{-- Polling: only active when not yet complete --}}
@if(in_array($review->status->value, ['pending', 'processing']))
<div id="processing-banner"
     class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6 text-center">
    <div class="flex items-center justify-center gap-3">
        <svg class="animate-spin h-5 w-5 text-blue-600"
             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10"
                    stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        <span class="text-blue-800 font-medium">
            Analyzing your resume — this usually takes 10–20 seconds...
        </span>
    </div>
</div>
@endif

@if($review->status->value === 'failed')
<div class="bg-red-50 border border-red-200 rounded-xl p-5 mb-6">
    <p class="text-red-700 font-medium">Analysis failed</p>
    <p class="text-red-600 text-sm mt-1">{{ $review->error_message }}</p>
    <a href="{{ route('reviews.create') }}"
       class="inline-block mt-3 text-sm text-red-700 underline">
        Try again →
    </a>
</div>
@endif

{{-- Results (only shown when complete) --}}
<div id="results-section"
     class="{{ $review->status->value !== 'completed' ? 'hidden' : '' }}">

    @if($review->isComplete())

    {{-- Header row --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Resume Analysis</h1>
            @if($review->job_title)
                <p class="text-gray-500 text-sm mt-1">
                    for {{ $review->job_title }}
                </p>
            @endif
            <p class="text-xs text-gray-400 mt-1">
                {{ $review->created_at->format('M d, Y · g:ia') }}
                · {{ $review->tokens_used }} tokens used
            </p>
        </div>

        {{-- Copy feedback button --}}
        <button id="copy-btn"
                onclick="copyFeedback()"
                class="flex items-center gap-2 px-4 py-2 border border-gray-300
                       rounded-lg text-sm text-gray-600 hover:bg-gray-50
                       transition">
            📋 Copy Feedback
        </button>
    </div>

    {{-- Score cards --}}
    <div class="grid grid-cols-2 gap-4 mb-6">

        {{-- Overall score --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 text-center
                    col-span-1">
            <p class="text-sm text-gray-500 mb-2">Overall Score</p>
            <div class="text-6xl font-bold
                        text-{{ $review->scoreColor() }}-600 mb-1">
                {{ $review->overall_score }}
            </div>
            <div class="text-sm font-medium text-{{ $review->scoreColor() }}-600">
                {{ $review->scoreLabel() }}
            </div>

            {{-- Score bar --}}
            <div class="mt-4 bg-gray-100 rounded-full h-2">
                <div class="bg-{{ $review->scoreColor() }}-500 h-2 rounded-full
                            transition-all"
                     style="width: {{ $review->overall_score }}%">
                </div>
            </div>
        </div>

        {{-- ATS score --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 text-center">
            <p class="text-sm text-gray-500 mb-2">ATS Score</p>
            @php $ats = $review->analysis['ats_score'] ?? 0; @endphp
            <div class="text-6xl font-bold
                        {{ $ats >= 80 ? 'text-green-600' :
                           ($ats >= 60 ? 'text-yellow-600' : 'text-red-600') }}
                        mb-1">
                {{ $ats }}
            </div>
            <div class="text-sm text-gray-500">ATS Compatibility</div>
            <div class="mt-4 bg-gray-100 rounded-full h-2">
                <div class="h-2 rounded-full transition-all
                            {{ $ats >= 80 ? 'bg-green-500' :
                               ($ats >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}"
                     style="width: {{ $ats }}%">
                </div>
            </div>
        </div>
    </div>

    {{-- Summary + Recommendation --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
        <h2 class="font-semibold text-gray-800 mb-3">Summary</h2>
        <p class="text-gray-700 text-sm leading-relaxed">
            {{ $review->analysis['summary'] ?? '' }}
        </p>
        @if(!empty($review->analysis['recommendation']))
            <div class="mt-4 pt-4 border-t border-gray-100">
                <span class="text-xs font-semibold text-gray-500
                             uppercase tracking-wide">
                    Recommendation:
                </span>
                <span class="ml-2 text-sm font-medium text-gray-800">
                    {{ $review->analysis['recommendation'] }}
                </span>
            </div>
        @endif
    </div>

    {{-- Section scores --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        @foreach($review->analysis['sections'] ?? [] as $name => $section)
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-800 capitalize">
                        {{ $name }}
                    </h3>
                    <span class="text-lg font-bold
                                 {{ $section['score'] >= 80 ? 'text-green-600' :
                                    ($section['score'] >= 60 ? 'text-yellow-600' :
                                    'text-red-600') }}">
                        {{ $section['score'] }}/100
                    </span>
                </div>

                <div class="bg-gray-100 rounded-full h-1.5 mb-3">
                    <div class="h-1.5 rounded-full
                                {{ $section['score'] >= 80 ? 'bg-green-500' :
                                   ($section['score'] >= 60 ? 'bg-yellow-500' :
                                   'bg-red-500') }}"
                         style="width: {{ $section['score'] }}%">
                    </div>
                </div>

                <p class="text-xs text-gray-600 mb-3">
                    {{ $section['feedback'] }}
                </p>

                @if(!empty($section['improvements']))
                    <ul class="space-y-1">
                        @foreach($section['improvements'] as $improvement)
                            <li class="text-xs text-gray-500 flex gap-2">
                                <span class="text-indigo-500 shrink-0">→</span>
                                {{ $improvement }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>

    {{-- Strengths + Gaps --}}
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-green-50 border border-green-200 rounded-2xl p-5">
            <h3 class="font-semibold text-green-800 mb-3">
                ✅ Top Strengths
            </h3>
            <ul class="space-y-2">
                @foreach($review->analysis['top_strengths'] ?? [] as $strength)
                    <li class="text-sm text-green-700 flex gap-2">
                        <span class="shrink-0">•</span>
                        {{ $strength }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-2xl p-5">
            <h3 class="font-semibold text-red-800 mb-3">
                ⚠️ Critical Gaps
            </h3>
            <ul class="space-y-2">
                @foreach($review->analysis['critical_gaps'] ?? [] as $gap)
                    <li class="text-sm text-red-700 flex gap-2">
                        <span class="shrink-0">•</span>
                        {{ $gap }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Keyword match --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
        <h2 class="font-semibold text-gray-800 mb-4">Keyword Analysis</h2>
        <div class="grid grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-green-700 uppercase
                          tracking-wide mb-2">
                    ✅ Matched ({{ count($review->analysis['keyword_match']['matched'] ?? []) }})
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($review->analysis['keyword_match']['matched'] ?? [] as $kw)
                        <span class="px-2 py-1 bg-green-100 text-green-700
                                     text-xs rounded-full">
                            {{ $kw }}
                        </span>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="text-xs font-semibold text-red-700 uppercase
                          tracking-wide mb-2">
                    ❌ Missing ({{ count($review->analysis['keyword_match']['missing'] ?? []) }})
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach($review->analysis['keyword_match']['missing'] ?? [] as $kw)
                        <span class="px-2 py-1 bg-red-100 text-red-700
                                     text-xs rounded-full">
                            {{ $kw }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex gap-3">
        <a href="{{ route('reviews.create') }}"
           class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium
                  rounded-lg hover:bg-indigo-700 transition">
            Review Another Resume
        </a>
        <a href="{{ route('dashboard') }}"
           class="px-5 py-2 border border-gray-300 text-gray-700 text-sm
                  font-medium rounded-lg hover:bg-gray-50 transition">
            ← Dashboard
        </a>
    </div>

    @endif
</div>

@push('scripts')
<script>
// ── Status polling ────────────────────────────────────────────────────────────
@if(in_array($review->status->value, ['pending', 'processing']))
(function () {
    const statusUrl      = '{{ route("reviews.status", $review) }}';
    const banner         = document.getElementById('processing-banner');
    const resultsSection = document.getElementById('results-section');
    let   interval       = null;

    function poll() {
        fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(function (data) {
            if (data.status === 'completed') {
                clearInterval(interval);
                // Full reload to render the results blade template
                window.location.reload();
            }

            if (data.status === 'failed') {
                clearInterval(interval);
                window.location.reload();
            }
        })
        .catch(err => console.error('Poll error:', err));
    }

    interval = setInterval(poll, 3000);
    poll(); // immediate first check
})();
@endif

// ── Copy feedback ─────────────────────────────────────────────────────────────
function copyFeedback() {
    @if($review->isComplete())
    const analysis = @json($review->analysis);

    let text = `RESUME ANALYSIS REPORT\n`;
    text += `${'='.repeat(40)}\n\n`;
    text += `Overall Score: ${analysis.overall_score}/100\n`;
    text += `ATS Score:     ${analysis.ats_score}/100\n\n`;
    text += `SUMMARY\n${analysis.summary}\n\n`;
    text += `RECOMMENDATION\n${analysis.recommendation}\n\n`;

    text += `TOP STRENGTHS\n`;
    (analysis.top_strengths || []).forEach(s => text += `• ${s}\n`);
    text += `\nCRITICAL GAPS\n`;
    (analysis.critical_gaps || []).forEach(g => text += `• ${g}\n`);
    text += '\n';

    text += `SECTION SCORES\n`;
    Object.entries(analysis.sections || {}).forEach(([name, section]) => {
        text += `\n${name.toUpperCase()} — ${section.score}/100\n`;
        text += `${section.feedback}\n`;
        (section.improvements || []).forEach(i => text += `→ ${i}\n`);
    });

    text += `\nKEYWORDS MATCHED: ${(analysis.keyword_match?.matched || []).join(', ')}\n`;
    text += `KEYWORDS MISSING: ${(analysis.keyword_match?.missing || []).join(', ')}\n`;

    navigator.clipboard.writeText(text).then(function () {
        const btn = document.getElementById('copy-btn');
        btn.textContent = '✅ Copied!';
        setTimeout(() => btn.textContent = '📋 Copy Feedback', 2500);
    });
    @endif
}
</script>
@endpush

@endsection