<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
    <title>@yield('title', 'TelyuHub')</title>
</head>

<body class="flex min-h-screen bg-gray-100">

    {{-- Sidebar --}}
    <nav class="bg-gray-300 w-64 min-h-screen py-8 px-6">
        <a href="{{ route('users.main') }}" class="flex justify-center">
            <img src="{{ asset('images/logo.png') }}" class="h-9 mb-20" alt="Logo">
        </a>

        <div class="flex flex-col gap-y-2">
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="{{ route('profile.index') }}">Account Management</a>
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="{{ route('users.events.index') }}">Request Events</a>
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="">Request</a>
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="">Settings</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded text-start text-red-600 px-4 py-2 w-full hover:bg-red-700/30 transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    {{-- Main content --}}
    <main class="flex-1 py-8 px-10 overflow-y-auto">
        @yield('settings-content')
    </main>

</body>
</html>
