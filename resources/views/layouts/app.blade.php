<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'API Health Monitor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    {{-- top bar --}}
    <header class="border-b border-slate-800 bg-slate-900">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-base sm:text-lg whitespace-nowrap shrink-0">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                API Health Monitor
            </a>
            <nav class="flex items-center gap-3 sm:gap-5 text-sm">
                <a href="{{ route('dashboard') }}" class="hover:text-emerald-400 hidden sm:inline">Dashboard</a>
                <a href="{{ route('monitors.index') }}" class="hover:text-emerald-400">Monitors</a>
                <a href="{{ route('monitors.create') }}"
                   class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg whitespace-nowrap">
                    + Add<span class="hidden sm:inline"> Monitor</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-6 sm:py-8 overflow-x-hidden">
        @if (session('success'))
            <div id="flash" class="mb-5 rounded-lg bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- toast for AJAX messages --}}
    <div id="toast" class="hidden fixed bottom-5 right-5 z-50 rounded-lg px-4 py-3 text-sm shadow-lg"></div>

    <script>
        // send CSRF token with AJAX
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        function showToast(message, ok = true) {
            $('#toast')
                .text(message)
                .removeClass('hidden bg-emerald-600 bg-red-600')
                .addClass(ok ? 'bg-emerald-600' : 'bg-red-600')
                .fadeIn();
            setTimeout(() => $('#toast').fadeOut(), 3000);
        }

        // hide flash message after 3 sec
        setTimeout(() => $('#flash').fadeOut(), 3000);
    </script>
    @stack('scripts')
</body>
</html>
