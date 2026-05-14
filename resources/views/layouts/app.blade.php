<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Resume AI Lab')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- Navigation --}}
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

            {{-- Brand --}}
            <a href="{{-- route('home') --}}"
               class="text-xl font-bold text-indigo-600 tracking-tight">
                Resume<span class="text-gray-800">AI</span> Lab
            </a>

            {{-- Nav links --}}
            <div class="flex items-center gap-6 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="text-gray-600 hover:text-indigo-600 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('reviews.create') }}"
                       class="text-gray-600 hover:text-indigo-600 transition">
                        New Review
                    </a>

                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-gray-600 hover:text-indigo-600 transition">
                            ⚙️ Admin
                        </a>
                    @endif

                    {{-- Plan badge --}}
                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                        {{ auth()->user()->plan === 'forge'  ? 'bg-purple-100 text-purple-700' :
                           (auth()->user()->plan === 'ignite' ? 'bg-blue-100 text-blue-700' :
                           'bg-gray-100 text-gray-600') }}">
                        {{ auth()->user()->planLabel() }}
                    </span>

                    {{-- User dropdown --}}
                    <span class="text-gray-500">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="text-gray-500 hover:text-red-600 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-gray-600 hover:text-indigo-600 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-lg
                              hover:bg-indigo-700 transition text-sm font-medium">
                        Get Started Free
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Flash messages --}}
    <div class="max-w-6xl mx-auto px-4 pt-4">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800
                        rounded-lg px-4 py-3 text-sm mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800
                        rounded-lg px-4 py-3 text-sm mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Page content --}}
    <main class="max-w-6xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>