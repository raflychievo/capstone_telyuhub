<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
    <title>@yield('title', 'TelyuHub - Administrator')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
</head>

<body class="flex h-screen overflow-hidden bg-gray-100">
    <nav class="bg-white w-[300px] shrink-0 h-screen shadow-md py-8 px-6 overflow-hidden">
        <a class="flex justify-self-center" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" class="h-9 mb-20" alt="Logo">
        </a>

        <div class="flex flex-col gap-y-3">
            <a href="{{ route('admin.dashboard') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30 {{ request()->routeIs('admin.dashboard*') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.users') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30 {{ request()->routeIs('admin.users*') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Users List
            </a>

            <a href="{{ route('admin.events') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30 {{ request()->routeIs('admin.events*') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Events List
            </a>

            <a href="{{ route('admin.requests') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30 {{ request()->routeIs('admin.requests*') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Requested Event
            </a>

            <a href="{{ route('admin.editRequests') }}"
            class="rounded px-4 py-2 hover:bg-gray-500/30 {{ request()->routeIs('admin.editRequests*') ? 'text-black bg-gray-200' : 'text-slate-500' }}">
                Requested Edits
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded text-start text-red-600 px-4 py-2 w-full hover:bg-red-700/30">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="flex-1 h-screen py-8 px-10 overflow-hidden">
        @yield('admin-content')
    </main>
</body>
