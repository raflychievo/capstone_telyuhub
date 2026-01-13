<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Reset Password</title>
</head>
<body class="flex items-center justify-center min-h-screen bg-cover bg-center bg-no-repeat backdrop-blur"
      style="background-image: url('{{ asset('images/bg_login.jpg') }}');">

    <div class="flex flex-col bg-white rounded-xl shadow-xl w-full max-w-md p-8 gap-y-12">

        <img class="self-center h-auto w-32" src="{{ asset('images/logo.png') }}" alt="TelyuHub">

        <form method="POST" action="{{ route('auth.reset-password') }}">
            @csrf

            <h1 class="text-2xl font-semibold">Reset Password</h1>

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
                <input type="hidden" name="email" value="{{ session('email') }}">

                <div>
                    <label class="text-[#5d5d5d]" for="password">New Password</label>
                    <input
                        id="password"
                        class="rounded-xl border border-[#a3a3a3] w-full py-2 px-4"
                        type="password"
                        name="password"
                        required
                    >
                </div>

                <div>
                    <label class="text-[#5d5d5d]" for="password_confirmation">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        class="rounded-xl border border-[#a3a3a3] w-full py-2 px-4"
                        type="password"
                        name="password_confirmation"
                        required
                    >
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button
                    class="bg-[#B22D30] hover:bg-[#731e20] transition text-white rounded-xl shadow py-2 px-6">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</body>
</html>
