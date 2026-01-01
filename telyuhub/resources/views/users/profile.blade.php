<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Profile Settings</title>
</head>

<body class="mx-10 my-5">
    <h2 class="text-2xl font-bold mb-6">Update Profile</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-200 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-200 text-red-800 rounded-lg">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $profilePic = auth()->user()->profile_picture
            ? asset('storage/' . auth()->user()->profile_picture)
            : asset('images/default_profile.png');
    @endphp

    <div class="flex mb-6">
        <button
            type="button"
            onclick="document.getElementById('profilePicInput').click()"
            class="relative group"
        >
            <img
                id="avatarPreview"
                src="{{ $profilePic }}"
                class="h-50 w-50 rounded-full object-cover border-4 border-gray-300 shadow-md group-hover:opacity-75 transition"
                alt="Profile Picture"
            >

            <div class="absolute inset-0 rounded-full bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                <span class="text-white text-sm font-medium">Change</span>
            </div>
        </button>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="file" name="profile_picture" id="profilePicInput" class="hidden">

        <div>
            <label class="block font-medium mb-1">Name</label>
            <input
                type="text"
                name="name"
                value="{{ auth()->user()->name }}"
                class="w-full border rounded-lg px-3 py-2"
            >
        </div>

        <div>
            <label class="block font-medium mb-1">Current Password</label>
            <input
                type="password"
                name="current_password"
                class="w-full border rounded-lg px-3 py-2"
            >
        </div>

        <div>
            <label class="block font-medium mb-1">New Password</label>
            <input
                type="password"
                name="new_password"
                class="w-full border rounded-lg px-3 py-2"
            >
        </div>

        <div>
            <label class="block font-medium mb-1">Confirm New Password</label>
            <input
                type="password"
                name="new_password_confirmation"
                class="w-full border rounded-lg px-3 py-2"
            >
        </div>

        <button type="submit"
                class="w-max bg-blue-600 text-white py-2 rounded-lg mt-4 px-4 hover:bg-blue-700 transition">
            Update Profile
        </button>
    </form>

    <script>
        document.getElementById('profilePicInput').addEventListener('change', function(event) {
            if (event.target.files && event.target.files[0]) {
                const img = document.getElementById('avatarPreview');
                img.src = URL.createObjectURL(event.target.files[0]);
            }
        });
    </script>
</body>
</html>
