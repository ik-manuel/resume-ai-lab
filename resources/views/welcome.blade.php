@extends('layouts.app')
@section('title', 'Resume AI Lab — AI-Powered Resume Reviews')

@section('content')

{{-- ── HERO ─────────────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden">

    {{-- Background gradient blob --}}
    <div class="absolute inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full
                    bg-indigo-100 opacity-60 blur-3xl"></div>
        <div class="absolute top-20 -left-20 w-72 h-72 rounded-full
                    bg-violet-100 opacity-50 blur-3xl"></div>
    </div>

    <div class="text-center pt-20 pb-16 px-4">

        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full
                    bg-white border border-indigo-200 shadow-sm mb-8">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
            <span class="text-xs font-semibold text-indigo-700 tracking-wide uppercase">
                Powered by Llama 3.3 · Built with Laravel
            </span>
        </div>

        {{-- Headline --}}
        <h1 class="text-5xl sm:text-6xl font-extrabold text-gray-900
                   leading-tight tracking-tight mb-6 max-w-3xl mx-auto">
            Get your resume reviewed
            <span class="relative inline-block">
                <span class="relative z-10 text-indigo-600">by AI</span>
                <span class="absolute bottom-1 left-0 w-full h-3
                             bg-indigo-100 rounded -z-10"></span>
            </span>
            in seconds
        </h1>

        <p class="text-xl text-gray-500 mb-10 max-w-xl mx-auto leading-relaxed">
            Upload your resume, paste the job description.
            Get a scored analysis with keyword gaps and
            section-by-section improvements — instantly.
        </p>

        {{-- CTAs --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2 px-8 py-4 bg-indigo-600
                      text-white text-base font-semibold rounded-xl shadow-lg
                      hover:bg-indigo-700 hover:shadow-indigo-200
                      hover:shadow-xl transition-all duration-200">
                Start for free
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 px-8 py-4 bg-white
                      text-gray-700 text-base font-semibold rounded-xl
                      border border-gray-200 shadow-sm hover:bg-gray-50
                      hover:shadow transition-all duration-200">
                Sign in
            </a>
        </div>

        <p class="text-sm text-gray-400 mt-4">
            No credit card required · 3 free reviews/month
        </p>
    </div>

    {{-- ── Fake review card (social proof visual) ── --}}
    <div class="max-w-2xl mx-auto px-4 pb-20">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6
                    relative overflow-hidden">

            {{-- Decorative top bar --}}
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r
                        from-indigo-500 via-violet-500 to-purple-500"></div>

            <div class="flex items-start justify-between mb-5">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide
                               font-semibold mb-1">
                        Resume Analysis
                    </p>
                    <p class="text-sm font-semibold text-gray-700">
                        Senior Backend Engineer
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-4xl font-extrabold text-indigo-600">82</div>
                    <div class="text-xs text-gray-400">Overall Score</div>
                </div>
            </div>

            {{-- Score bars --}}
            <div class="space-y-3 mb-5">
                @foreach([
                    ['Experience', 88, 'indigo'],
                    ['Skills',     82, 'violet'],
                    ['Education',  75, 'purple'],
                    ['Format',     90, 'blue'],
                ] as [$label, $score, $color])
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-500 w-20 shrink-0">
                        {{ $label }}
                    </span>
                    <div class="flex-1 bg-gray-100 rounded-full h-2">
                        <div class="bg-{{ $color }}-500 h-2 rounded-full"
                             style="width: {{ $score }}%"></div>
                    </div>
                    <span class="text-xs font-semibold text-gray-700 w-8
                                 text-right">
                        {{ $score }}
                    </span>
                </div>
                @endforeach
            </div>

            {{-- Keywords --}}
            <div class="flex flex-wrap gap-2">
                @foreach(['Laravel', 'PostgreSQL', 'REST APIs', 'Docker'] as $kw)
                    <span class="px-2 py-1 bg-green-100 text-green-700
                                 text-xs rounded-full font-medium">
                        ✓ {{ $kw }}
                    </span>
                @endforeach
                @foreach(['Kubernetes', 'Terraform'] as $kw)
                    <span class="px-2 py-1 bg-red-100 text-red-600
                                 text-xs rounded-full font-medium">
                        ✗ {{ $kw }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ── SOCIAL PROOF STRIP ──────────────────────────────────────────────────── --}}
<section class="border-y border-gray-100 bg-white py-6 mb-16">
    <div class="flex items-center justify-center gap-12 flex-wrap px-4">
        @foreach([
            ['🎯', 'Keyword gap analysis'],
            ['📊', 'Section-by-section scores'],
            ['⚡', 'ATS compatibility check'],
            ['🔒', 'Your data stays private'],
            ['🚀', 'Results in under 30s'],
        ] as [$icon, $text])
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>{{ $icon }}</span>
                <span class="font-medium text-gray-700">{{ $text }}</span>
            </div>
        @endforeach
    </div>
</section>

{{-- ── HOW IT WORKS ────────────────────────────────────────────────────────── --}}
<section id="how-it-works" class="py-16 px-4 max-w-4xl mx-auto">
    <div class="text-center mb-12">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-2">
            How it works
        </p>
        <h2 class="text-3xl font-extrabold text-gray-900">
            Three steps to a better resume
        </h2>
    </div>

    <div class="grid grid-cols-3 gap-8">
        @foreach([
            ['01', '📤', 'Upload your resume',
             'Upload your resume as a PDF. We extract and analyze the full text.'],
            ['02', '📋', 'Paste the job description',
             'Copy the job posting you\'re applying for. The more detail the better.'],
            ['03', '✅', 'Get your analysis',
             'Receive a scored breakdown with keyword gaps, section feedback, and specific improvements.'],
        ] as [$num, $icon, $title, $desc])
            <div class="relative text-center">
                {{-- Step number --}}
                <div class="inline-flex items-center justify-center w-12 h-12
                            rounded-2xl bg-indigo-50 border border-indigo-100
                            text-2xl mb-4">
                    {{ $icon }}
                </div>
                <div class="absolute top-0 left-0 text-xs font-bold
                             text-indigo-300 tracking-widest">
                    {{ $num }}
                </div>
                <h3 class="font-bold text-gray-900 mb-2">{{ $title }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ── FEATURES DEEP DIVE ──────────────────────────────────────────────────── --}}
<section class="py-16 px-4 bg-white rounded-3xl border border-gray-100
                shadow-sm mb-16 max-w-5xl mx-auto">
    <div class="text-center mb-12">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-2">
            What you get
        </p>
        <h2 class="text-3xl font-extrabold text-gray-900">
            Every review includes
        </h2>
    </div>

    <div class="grid grid-cols-2 gap-6">
        @foreach([
            ['🎯', 'Job Match Score',
             'A 0–100 score showing exactly how well your resume matches the job description\'s requirements and language.'],
            ['🤖', 'ATS Compatibility',
             'Know your ATS score before applying. Automated systems filter most resumes — see where you stand.'],
            ['🔑', 'Keyword Gap Analysis',
             'See which important keywords from the job description appear in your resume and which are missing.'],
            ['📝', 'Section-by-Section Feedback',
             'Experience, skills, education, and formatting each scored independently with specific improvement suggestions.'],
            ['💪', 'Top Strengths',
             'Know what\'s working well so you can lead with your strongest points in interviews.'],
            ['⚠️', 'Critical Gaps',
             'Identify the specific gaps that could be filtering you out — with clear instructions on how to close them.'],
        ] as [$icon, $title, $desc])
            <div class="flex gap-4 p-5 rounded-2xl hover:bg-gray-50 transition">
                <div class="text-2xl shrink-0">{{ $icon }}</div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">{{ $title }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ── PRICING ─────────────────────────────────────────────────────────────── --}}
<section id="pricing" class="py-16 px-4 mb-16 max-w-5xl mx-auto">
    <div class="text-center mb-12">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-2">
            Pricing
        </p>
        <h2 class="text-3xl font-extrabold text-gray-900">
            Simple, transparent pricing
        </h2>
        <p class="text-gray-500 mt-3">Start free. Upgrade when you need more.</p>
    </div>

    <div class="grid grid-cols-3 gap-6">

        {{-- Spark --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-8 flex flex-col">
            <div class="mb-6">
                <div class="text-3xl mb-2">✨</div>
                <h3 class="text-xl font-bold text-gray-900">Spark</h3>
                <div class="mt-3 flex items-end gap-1">
                    <span class="text-4xl font-extrabold text-gray-900">$0</span>
                    <span class="text-gray-400 mb-1">/month</span>
                </div>
                <p class="text-sm text-gray-500 mt-2">
                    Perfect for occasional job seekers
                </p>
            </div>
            <ul class="space-y-3 mb-8 flex-1">
                @foreach([
                    '3 resume reviews/month',
                    'Full AI analysis',
                    'Keyword gap report',
                    'Score history chart',
                ] as $feature)
                    <li class="flex items-start gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 shrink-0"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                  clip-rule="evenodd"/>
                        </svg>
                        {{ $feature }}
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('register') }}"
               class="block text-center py-3 px-4 rounded-xl border-2
                      border-indigo-600 text-indigo-600 font-semibold text-sm
                      hover:bg-indigo-50 transition">
                Get started free
            </a>
        </div>

        {{-- Ignite (highlighted) --}}
        <div class="bg-indigo-600 rounded-2xl p-8 flex flex-col relative
                    shadow-2xl shadow-indigo-200 scale-105">
            <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                <span class="bg-amber-400 text-amber-900 text-xs font-extrabold
                             px-4 py-1.5 rounded-full shadow-sm tracking-wide
                             uppercase">
                    Most Popular
                </span>
            </div>
            <div class="mb-6">
                <div class="text-3xl mb-2">🔥</div>
                <h3 class="text-xl font-bold text-white">Ignite</h3>
                <div class="mt-3 flex items-end gap-1">
                    <span class="text-4xl font-extrabold text-white">$9</span>
                    <span class="text-indigo-200 mb-1">/month</span>
                </div>
                <p class="text-sm text-indigo-200 mt-2">
                    For active job seekers
                </p>
            </div>
            <ul class="space-y-3 mb-8 flex-1">
                @foreach([
                    '20 resume reviews/month',
                    'Everything in Spark',
                    'Priority processing',
                    'Detailed ATS report',
                ] as $feature)
                    <li class="flex items-start gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-amber-400 mt-0.5 shrink-0"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                  clip-rule="evenodd"/>
                        </svg>
                        {{ $feature }}
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('register') }}"
               class="block text-center py-3 px-4 rounded-xl bg-white
                      text-indigo-600 font-semibold text-sm
                      hover:bg-indigo-50 transition shadow-lg">
                Start free trial
            </a>
        </div>

        {{-- Forge --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-8
                    flex flex-col">
            <div class="mb-6">
                <div class="text-3xl mb-2">⚒️</div>
                <h3 class="text-xl font-bold text-gray-900">Forge</h3>
                <div class="mt-3 flex items-end gap-1">
                    <span class="text-4xl font-extrabold text-gray-900">$29</span>
                    <span class="text-gray-400 mb-1">/month</span>
                </div>
                <p class="text-sm text-gray-500 mt-2">
                    For teams and power users
                </p>
            </div>
            <ul class="space-y-3 mb-8 flex-1">
                @foreach([
                    'Unlimited reviews',
                    'Everything in Ignite',
                    'Team sharing',
                    'API access',
                ] as $feature)
                    <li class="flex items-start gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-green-500 mt-0.5 shrink-0"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                  clip-rule="evenodd"/>
                        </svg>
                        {{ $feature }}
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('register') }}"
               class="block text-center py-3 px-4 rounded-xl border-2
                      border-gray-300 text-gray-700 font-semibold text-sm
                      hover:bg-gray-50 transition">
                Contact sales
            </a>
        </div>

    </div>
</section>

{{-- ── FINAL CTA ───────────────────────────────────────────────────────────── --}}
<section class="py-20 px-4 mb-8">
    <div class="max-w-2xl mx-auto text-center bg-indigo-600 rounded-3xl
                p-12 shadow-2xl shadow-indigo-200 relative overflow-hidden">

        {{-- Background decoration --}}
        <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full
                    bg-white opacity-5"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 rounded-full
                    bg-white opacity-5"></div>

        <h2 class="text-3xl font-extrabold text-white mb-4 relative">
            Ready to land your next role?
        </h2>
        <p class="text-indigo-200 mb-8 relative">
            Join professionals using Resume AI Lab to close the gap
            between their resume and their dream job.
        </p>
        <a href="{{ route('register') }}"
           class="inline-flex items-center gap-2 px-8 py-4 bg-white
                  text-indigo-600 text-base font-bold rounded-xl shadow-lg
                  hover:bg-indigo-50 transition relative">
            Get started free
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
        </a>
        <p class="text-indigo-300 text-sm mt-4 relative">
            Free forever · No credit card required
        </p>
    </div>
</section>
{{-- ── CONTACT ──────────────────────────────────────────────────────────────── --}}
<section class="py-16 px-4 mb-8 max-w-3xl mx-auto">
    <div class="text-center mb-10">
        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-2">
            Contact
        </p>
        <h2 class="text-3xl font-extrabold text-gray-900">Get in touch</h2>
        <p class="text-gray-500 mt-3 text-sm">
            Have a question, feedback, or want to discuss the Forge plan?
            We'd love to hear from you.
        </p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
        <form action="#" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Name
                    </label>
                    <input type="text"
                           name="name"
                           placeholder="Your name"
                           class="w-full border border-gray-300 rounded-xl px-4
                                  py-2.5 text-sm focus:outline-none focus:ring-2
                                  focus:ring-indigo-500"/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           placeholder="you@example.com"
                           class="w-full border border-gray-300 rounded-xl px-4
                                  py-2.5 text-sm focus:outline-none focus:ring-2
                                  focus:ring-indigo-500"/>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Subject
                </label>
                <select name="subject"
                        class="w-full border border-gray-300 rounded-xl px-4
                               py-2.5 text-sm focus:outline-none focus:ring-2
                               focus:ring-indigo-500 bg-white">
                    <option value="">Select a topic...</option>
                    <option value="general">General question</option>
                    <option value="billing">Billing / plans</option>
                    <option value="enterprise">Enterprise / Forge plan</option>
                    <option value="bug">Bug report</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Message
                </label>
                <textarea name="message"
                          rows="5"
                          placeholder="Tell us what's on your mind..."
                          class="w-full border border-gray-300 rounded-xl px-4
                                 py-2.5 text-sm focus:outline-none focus:ring-2
                                 focus:ring-indigo-500 resize-none"></textarea>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-indigo-600 text-white font-semibold
                           rounded-xl hover:bg-indigo-700 transition text-sm
                           flex items-center justify-center gap-2">
                Send message
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12
                             59.77 59.77 0 013.27 20.876L5.999 12zm0
                             0h7.5"/>
                </svg>
            </button>

            <p class="text-center text-xs text-gray-400">
                We typically respond within 24 hours.
            </p>
        </form>
    </div>

    {{-- Alternative contact --}}
    <div class="flex items-center justify-center gap-8 mt-8">
        <a href="mailto:hello@resumeailab.com"
           class="flex items-center gap-2 text-sm text-gray-500
                  hover:text-indigo-600 transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25
                         2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5
                         0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0
                         00-2.25 2.25m19.5 0v.243a2.25 2.25 0
                         01-1.07 1.916l-7.5 4.615a2.25 2.25 0
                         01-2.36 0L3.32 8.91a2.25 2.25 0
                         01-1.07-1.916V6.75"/>
            </svg>
            hello@resumeailab.com
        </a>
        <a href="https://github.com/ik-manuel/resume-ai-lab"
           target="_blank"
           class="flex items-center gap-2 text-sm text-gray-500
                  hover:text-indigo-600 transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path fill-rule="evenodd"
                      d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865
                         8.18 6.839 9.504.5.092.682-.217.682-.483
                         0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608
                         1.003.07 1.531 1.032 1.531 1.032.892 1.53
                         2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951
                         0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65
                         0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112
                         6.844c.85.004 1.705.115 2.504.337 1.909-1.296
                         2.747-1.027 2.747-1.027.546 1.379.202 2.398.1
                         2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339
                         4.695-4.566 4.943.359.309.678.92.678 1.855
                         0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019
                         10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"
                      clip-rule="evenodd"/>
            </svg>
            View on GitHub
        </a>
    </div>
</section>

{{-- ── FOOTER ──────────────────────────────────────────────────────────────── --}}
<footer class="border-t border-gray-200 bg-white mt-8">
    <div class="max-w-6xl mx-auto px-4 py-12">

        <div class="grid grid-cols-4 gap-8 mb-10">

            {{-- Brand column --}}
            <div class="col-span-1">
                <a href="{{ route('home') }}"
                   class="text-xl font-bold text-indigo-600 tracking-tight">
                    Resume<span class="text-gray-800">AI</span> Lab
                </a>
                <p class="text-sm text-gray-500 mt-3 leading-relaxed">
                    AI-powered resume analysis built on Laravel and
                    Llama 3.3. Open source and privacy-first.
                </p>
                <div class="flex items-center gap-3 mt-4">
                    <a href="https://github.com/ik-manuel/resume-ai-lab"
                       target="_blank"
                       class="text-gray-400 hover:text-gray-700 transition">
                        <svg class="w-5 h-5" fill="currentColor"
                             viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                  d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425
                                     2.865 8.18 6.839 9.504.5.092.682-.217.682-.483
                                     0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608
                                     1.003.07 1.531 1.032 1.531 1.032.892
                                     1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951
                                     0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65
                                     0 0 .84-.27 2.75 1.026A9.564 9.564 0
                                     0112 6.844c.85.004 1.705.115 2.504.337
                                     1.909-1.296 2.747-1.027 2.747-1.027.546
                                     1.379.202 2.398.1 2.651.64.7 1.028
                                     1.595 1.028 2.688 0 3.848-2.339 4.695-4.566
                                     4.943.359.309.678.92.678 1.855 0
                                     1.338-.012 2.419-.012 2.747 0
                                     .268.18.58.688.482A10.019 10.019 0
                                     0022 12.017C22 6.484 17.522 2 12 2z"
                                  clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Product --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-4">
                    Product
                </h4>
                <ul class="space-y-2">
                    @foreach([
                        ['How it works',  route('home') . '#how-it-works'],
                        ['Pricing',       route('home') . '#pricing'],
                        ['Get started',   route('register')],
                        ['Sign in',       route('login')],
                    ] as [$label, $href])
                        <li>
                            <a href="{{ $href }}"
                               class="text-sm text-gray-500 hover:text-indigo-600
                                      transition">
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Plans --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-4">
                    Plans
                </h4>
                <ul class="space-y-2">
                    @foreach([
                        ['✨ Spark — Free',  '3 reviews/month'],
                        ['🔥 Ignite — $9',  '20 reviews/month'],
                        ['⚒️ Forge — $29',  'Unlimited'],
                    ] as [$name, $detail])
                        <li>
                            <span class="text-sm text-gray-700 font-medium">
                                {{ $name }}
                            </span>
                            <span class="text-xs text-gray-400 block">
                                {{ $detail }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Built with --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-4">
                    Built with
                </h4>
                <ul class="space-y-2">
                    @foreach([
                        ['⚡', 'Laravel 13'],
                        ['🧠', 'Llama 3.3 70B'],
                        ['🐘', 'PostgreSQL'],
                        ['🎨', 'Tailwind CSS'],
                        ['⚙️', 'Laravel Queues'],
                    ] as [$icon, $tech])
                        <li class="flex items-center gap-2 text-sm text-gray-500">
                            <span>{{ $icon }}</span>
                            {{ $tech }}
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-gray-100 pt-6 flex items-center
                    justify-between flex-wrap gap-4">
            <p class="text-xs text-gray-400">
                © {{ date('Y') }} Resume AI Lab · Built by
                <a href="https://github.com/ik-manuel"
                   target="_blank"
                   class="text-indigo-500 hover:underline">
                    Ikechukwu Anigbata
                </a>
                as part of a 24-week AI Engineering roadmap.
            </p>
            <div class="flex items-center gap-6 text-xs text-gray-400">
                <span>Privacy-first · No data sold</span>
                <span class="flex items-center gap-1">
                    <span class="w-2 h-2 bg-green-500 rounded-full
                                 animate-pulse inline-block"></span>
                    All systems operational
                </span>
            </div>
        </div>

    </div>
</footer>

@endsection


<style>
html {
  scroll-behavior: smooth;
}
</style>