<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <title>@yield('title', 'TelyuHub')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />
    <link  href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet"/>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col relative">

    <nav class="sticky top-5 rounded-4xl bg-white shadow-md py-2 px-6 mx-10 z-20 flex justify-between self-center items-center w-[95%]">
        <a href="{{ route('users.main') }}"><img src="{{ asset('images/logo.png') }}" class="h-8" alt="Logo"></a>

        <form action="{{ route('users.events.catalog') }}" method="GET" class="relative">
            <i class="absolute left-4 top-1/2 -translate-y-1/2 fas fa-search"></i>
            <input
                class="bg-gray-200 rounded-2xl shadow w-70 pl-10 pr-2 py-2"
                type="search"
                name="q"
                id="search"
                placeholder="Search events..."
                value="{{ request('q') }}"
            >
        </form>

        <div class="space-x-6">
            <a class="hover:underline transition" href="{{ route('users.events.catalog') }}">Events</a>
            <a class="hover:underline transition" href="">News</a>
            <a class="hover:underline transition" href="{{ route('users.bookmarks.index') }}">Bookmarks</a>
        </div>

        <div class="flex items-center gap-4" x-data="{ open: false }">
            @auth
                @php
                    $profilePic = Auth::user()->profile_picture
                        ? asset('storage/' . Auth::user()->profile_picture)
                        : asset('images/default_profile.png');
                @endphp

                <div class="flex items-center gap-3 cursor-pointer" @click="open = !open">
                    @php
                        $nameParts = explode(' ', trim(Auth::user()->name));

                        $firstThree = array_slice($nameParts, 0, 3);
                        $initial = isset($nameParts[3]) ? strtoupper(substr($nameParts[3], 0, 1)) : null;
                    @endphp

                    <span class="text-gray-700 font-medium">
                        {{ implode(' ', $firstThree) }}{{ $initial ? ' ' . $initial : '' }}
                    </span>

                    <img
                        src="{{ $profilePic }}"
                        alt="Profile"
                        class="h-12 w-12 rounded-full object-cover border border-gray-300"
                    >
                </div>

                <div
                    x-show="open"
                    @click.away="open = false"
                    x-transition
                    class="absolute right-10 top-20 text-sm bg-white rounded-xl shadow-lg py-3 w-48"
                >
                    <a href="{{ route('profile.index') }}"
                    class="block px-4 py-2 hover:bg-gray-100">
                        Account Management
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>

    </nav>

    <main class="grow mb-35">
        @yield('users-content')
    </main>
    <footer class="bg-gray-900 text-white px-20 py-10 h-50">
        <div class="grid grid-cols-4 justify-items-center gap-10">
            <img src="{{ asset('images/logo.png') }}" class="self-center h-12" alt="Logo">
            <div class="px-5">
                <h3 class="text-xl mb-5">Address</h3>
                <p class="text-sm">
                    Gedung Panehan Pasca Sarjana Lantai 1,
                    Jl. Telekomunikasi Terusan Buah Batu,
                    Bandung - 40257, Indonesia
                </p>
            </div>
            <div class="px-5">
                <h3 class="text-xl mb-5">Other Links</h3>
                <div class="flex space-x-4">
                    <a href="https://lms.telkomuniversity.ac.id/"><img src="{{ asset('images/celoe.png') }}" class="h-12" alt="Celoe"></a>
                    <a href="https://igracias.telkomuniversity.ac.id/"><img src="{{ asset('images/igracias.png') }}" class="h-12" alt="Igracias"></a>
                </div>

            </div>
            <div class="px-5">
                <h3 class="text-xl mb-5">Social Media</h3>
                <div class="text-gray-500 space-x-2">
                    <i class="fab fa-facebook text-xl hover:text-white transition"></i>
                    <i class="fab fa-twitter text-xl hover:text-white transition"></i>
                    <i class="fab fa-linkedin text-xl hover:text-white transition"></i>
                    <i class="fab fa-google text-xl hover:text-white transition"></i>
                    <i class="fab fa-youtube text-xl hover:text-white transition"></i>
                    <i class="fab fa-instagram text-xl hover:text-white transition"></i>
                </div>

            </div>
        </div>
    </footer>
</body>
