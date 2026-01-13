<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Verify Security Code</title>
</head>

<body class="flex items-center justify-center min-h-screen bg-cover bg-center bg-no-repeat backdrop-blur"
      style="background-image: url('{{ asset('images/bg_login.jpg') }}');">

    <div class="flex flex-col bg-white rounded-xl shadow-xl w-full max-w-md p-8 gap-y-10">

        <img class="self-center w-32" src="{{ asset('images/logo.png') }}" alt="TelyuHub">

        {{-- VERIFY CODE FORM --}}
        <form method="POST" action="{{ route('auth.verify-reset-code') }}">
            @csrf

            <h1 class="text-2xl font-semibold mb-4">Enter Security Code</h1>

            {{-- ERROR MESSAGE --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 rounded-lg p-3 mb-4">
                    <ul class="text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-5">
                <input type="hidden" name="email" value="{{ session('email') }}">

                <div>
                    <label class="text-[#5d5d5d]" for="code">6-Digit Code</label>
                    <input
                        id="code"
                        class="rounded-xl border border-[#a3a3a3] w-full py-2 px-4"
                        type="text"
                        name="code"
                        maxlength="6"
                        required
                    >
                </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex justify-between items-center mt-6">

                {{-- VERIFY BUTTON --}}
                <button
                    type="submit"
                    class="bg-[#B22D30] hover:bg-[#731e20] transition text-white rounded-xl shadow py-2 px-6">
                    Verify Code
                </button>

                {{-- RESEND FORM --}}
                </form>

                <form method="POST" action="{{ route('auth.send-reset-code') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('email') }}">

                    <button
                        id="retryBtn"
                        type="submit"
                        disabled
                        class="text-sm text-gray-400 cursor-not-allowed"
                    >
                        Retry in <span id="timer">30</span>s
                    </button>
                </form>

            </div>

    </div>

    {{-- COUNTDOWN SCRIPT --}}
    <script>
        let seconds = 30;
        const timerEl = document.getElementById('timer');
        const retryBtn = document.getElementById('retryBtn');

        const countdown = setInterval(() => {
            seconds--;
            timerEl.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(countdown);
                retryBtn.disabled = false;
                retryBtn.classList.remove('text-gray-400', 'cursor-not-allowed');
                retryBtn.classList.add('text-[#488DFF]', 'hover:text-[#2f5da8]');
                retryBtn.textContent = 'Resend Security Code';
            }
        }, 1000);
    </script>

</body>
</html>
