<!DOCTYPE html>
<html lang="en" class="overflow-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
    <title>@yield('title', 'TelyuHub')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
</head>

<body class="flex h-screen overflow-hidden bg-gray-100">

    {{-- Sidebar --}}
    <nav class="bg-white w-[300px] shrink-0 h-screen shadow-md py-8 px-6 overflow-hidden">
        <a href="{{ route('users.main') }}" class="flex justify-center">
            <img src="{{ asset('images/logo.png') }}" class="h-9 mb-20" alt="Logo">
        </a>

        <div class="flex flex-col gap-y-3">
            <a href="{{ route('profile.index') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30
            {{ request()->routeIs('profile.*') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Account Management
            </a>

            <a href="{{ route('users.events.index') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30
            {{ request()->routeIs('users.events.index') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Request Events
            </a>

            <a href="{{ route('users.events.requestEdit') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30
            {{ request()->routeIs('users.events.requestEdit') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Request Edit
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="rounded text-start text-red-600 px-4 py-2 w-full hover:bg-red-700/30 transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>


    {{-- Main content --}}
    <main class="flex-1 h-screen py-8 px-10 overflow-hidden">
        @yield('settings-content')
    </main>

</body>
</html>
