<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_alt.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>TelyuHub</title>
</head>
<body class="grid grid-cols-[1fr_3fr]">
    <div class="grid grid-rows-[1fr 3fr] py-15">
        <img class="justify-self-center h-auto w-60" src="{{ asset('images/logo.png') }}" alt="TelyuHub">
        <div class="flex flex-col items-center">
            <div class="space-y-10">
                <a class="flex w-75 items-center gap-5 border border-[#a1a1a1] rounded-xl pr-8 pl-4 py-2" href="{{ route('login') }}">
                    <img class="h-8" src="{{ asset('images/logo_alt.png') }}" alt="TH">
                    <p class="text-sm text-[#5d5d5d]">Use your TH Account</p>
                </a>
                <a class="flex w-75 items-center gap-5 border border-[#a1a1a1] rounded-xl pr-8 pl-4 py-2" href="{{ route('login') }}">
                    <img class="h-8" src="{{ asset('images/google.png') }}" alt="Google">
                    <p class="text-sm text-[#5d5d5d]">Use your Google Account</p>
                </a>
            </div>
            <img class="w-75 my-10" src="{{ asset('images/or_line.png') }}" alt="or">
            <a class="w-75 items-center rounded-xl bg-[#a90d00] shadow-md py-3" href="{{ route('register') }}">
                <p class="text-white text-center">Sign up Now</p>
            </a>
        </div>
    </div>
    <div>
        <img class="h-screen w-auto object-cover" src="{{ asset('images/welcome.png') }}" alt="Image">
    </div>
</body>
</html>
