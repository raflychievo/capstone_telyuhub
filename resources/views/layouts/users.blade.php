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

<body class="bg-gray-100 min-h-screen flex flex-col relative">

    <nav class="sticky top-5 rounded-4xl bg-white shadow-md py-2 px-6 mx-10 z-10 flex justify-between self-center items-center w-[95%]">
        <a href="{{ route('users.main') }}"><img src="{{ asset('images/logo.png') }}" class="h-8" alt="Logo"></a>

        <div class="relative">
            <i class="absolute left-4 top-1/2 -translate-1/2 fas fa-search"></i>
            <input class="bg-white rounded-2xl shadow-xl w-70 pl-8 pr-2 py-2" type="search" name="search" id="search">
        </div>

        <div class="space-x-6">
            <a class="hover:underline transition" href="">Event</a>
            <a class="hover:underline transition" href="">Bookmark</a>
            <a class="hover:underline transition" href="">Registration</a>
            <a class="hover:underline transition" href="{{ route('users.events.index') }}">Request</a>
        </div>

        <div class="flex items-center gap-4" x-data="{ open: false }">
            @auth
                @php
                    $profilePic = Auth::user()->profile_picture
                        ? asset('storage/' . Auth::user()->profile_picture)
                        : asset('images/default_profile.png');
                @endphp

                <!-- Profile + Name -->
                <div class="flex items-center gap-3 cursor-pointer" @click="open = !open">
                    <span class="text-gray-700 font-medium">
                        {{ Auth::user()->name }}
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

                    <a href=""
                    class="block px-4 py-2 hover:bg-gray-100">
                        Settings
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

    <main>
        @yield('users-content')
    </main>

    <footer class="bg-[#FFE5E5]  shadow-inner px-10 py-8 mt-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-sm text-gray-600">
            
            <!-- CELOE -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">CELOE</h3>
                <p class="font-medium text-gray-700">
                    Center of e-Learning and Open Education
                </p>
                <p class="mt-3">
                    Gedung Panehan Pasca Sarjana Lantai 1,<br>
                    Jl. Telekomunikasi Terusan Buah Batu,<br>
                    Bandung - 40257, Indonesia
                </p>
            </div>

            <!-- CONTACT -->
            <div>
                <h3 class="font-semibold text-white mb-2">Contact</h3>
                <p>
                    Email:
                    <a
                        href="mailto:clove@telkomuniversity.ac.id"
                        class="hover:underline"
                    >
                        clove@telkomuniversity.ac.id
                    </a>
                </p>
                <p class="mt-2">Khusus Dosen: +62 821-1666-3563</p>
                <p>Khusus Mahasiswa: +62 812-2200-1813</p>
            </div>

            <!-- LINKS -->
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">Related Links</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="hover:underline">
                            Open Library Telkom University
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:underline">
                            Career, Alumni & Endowment Telkom University
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="text-center text-xs text-gray-500 mt-8">
            © {{ date('Y') }} Telkom University. All rights reserved.
        </div>
    </footer>
</body>
