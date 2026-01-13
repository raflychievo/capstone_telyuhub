<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>TelyuHub - Login</title>
</head>

<body class="flex items-center justify-center min-h-screen bg-cover bg-center bg-no-repeat backdrop-blur"
      style="background-image: url('{{ asset('images/bg_login.jpg') }}');">

    <div class="flex flex-col bg-white rounded-xl shadow-xl w-full max-w-md p-8 gap-y-12">

        <img class="self-center h-auto w-32" src="{{ asset('images/logo.png') }}" alt="TelyuHub">

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <h1 class="text-2xl font-semibold">Login</h1>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 rounded-lg p-3 mb-4">
                    <ul class="text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-5 mt-8">

                <div>
                    <label class="text-[#5d5d5d]" for="email">Email</label>
                    <input
                        id="email"
                        class="rounded-xl border border-[#a3a3a3] w-full py-2 px-4"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div>
                    <label class="text-[#5d5d5d]" for="password">Password</label>
                    <input
                        id="password"
                        class="rounded-xl border border-[#a3a3a3] w-full py-2 px-4"
                        type="password"
                        name="password"
                        required
                    >
                </div>

                <p class="text-sm text-[#488DFF]">
                    Don't have an account?
                    <a class="hover:text-[#2f5da8] transition" href="{{ route('register') }}">
                        Sign up Now
                    </a>
                </p>
            </div>

            <div class="flex justify-between items-end mt-6">
                <a class="text-sm text-[#488DFF] hover:text-[#2f5da8] transition" href="{{ route('auth.forgot-password') }}">
                    Forgot Password
                </a>

                <button
                    class="bg-[#B22D30] hover:bg-[#731e20] transition text-white rounded-xl shadow py-2 px-6">
                    Sign in
                </button>
            </div>

        </form>
    </div>
</body>
</html>
