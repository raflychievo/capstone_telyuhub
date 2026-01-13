<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Forgot Password</title>
</head>

<body class="flex items-center justify-center min-h-screen bg-cover bg-center bg-no-repeat backdrop-blur"
      style="background-image: url('{{ asset('images/bg_login.jpg') }}');">

    <div class="flex flex-col bg-white rounded-xl shadow-xl w-full max-w-md p-8 gap-y-12">

        <img class="self-center h-auto w-32" src="{{ asset('images/logo.png') }}" alt="TelyuHub">

        <form method="POST" action="{{ route('auth.send-reset-code') }}">
            @csrf

            <h1 class="text-2xl font-semibold">Forgot Password</h1>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 rounded-lg p-3 mb-4">
                    <ul class="text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Success Message --}}
            @if (session('status'))
                <div class="bg-green-100 text-green-700 rounded-lg p-3 mb-4 text-sm">
                    {{ session('status') }}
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
                    <label class="text-[#5d5d5d]" for="phone_number">Phone Number</label>
                    <input
                        id="phone_number"
                        class="rounded-xl border border-[#a3a3a3] w-full py-2 px-4"
                        type="text"
                        name="phone_number"
                        value="{{ old('phone_number') }}"
                        required
                    >
                </div>

            </div>

            <div class="flex justify-end mt-8">
                <button
                    class="bg-[#B22D30] hover:bg-[#731e20] transition text-white rounded-xl shadow py-2 px-6">
                    Send Security Code
                </button>
            </div>
        </form>
    </div>
</body>
</html>
