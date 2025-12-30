<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
    <title>@yield('title', 'TelyuHub')</title>
</head>

<body class="flex">
    <nav class="bg-gray-300 w-70 h-screen py-8 px-6">
        <a class="flex justify-self-center" href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/logo.png') }}" class="h-9 mb-20" alt="Logo"></a>
        <div class="flex flex-col gap-y-2">
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="">Dashboard</a>
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="{{ route('admin.events') }}">Event</a>
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="{{ route('admin.requests') }}">Request</a>
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="{{ route('admin.users.index') }}">Users</a>
            <a class="rounded px-4 py-2 hover:bg-gray-400" href="">Settings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="rounded text-start text-red-600 px-4 py-2 w-full hover:bg-red-700/30">
                    Logout
                </button>
            </form>
        </div>

    </nav>
    <main class="py-8 px-10">
        @yield('admin-content')
    </main>
</body>
