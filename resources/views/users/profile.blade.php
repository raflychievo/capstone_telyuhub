@extends('layouts.settings')

@section('settings-content')
<div>
    <h2 class="text-2xl font-bold mb-6">Profile Management</h2>

    {{-- Success message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-200 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error messages --}}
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
        $user = auth()->user();
        $profilePic = $user->profile_picture
            ? asset('storage/' . $user->profile_picture)
            : asset('images/default_profile.png');
    @endphp

    {{-- Header --}}
    <div class="rounded-xl bg-white shadow-md px-6 py-6">
        <div class="flex items-center gap-6 mb-4">
            {{-- Avatar --}}
            <div class="flex flex-col items-center gap-3">
                <img
                    id="avatarPreview"
                    src="{{ $profilePic }}"
                    data-default-avatar="{{ asset('images/default_profile.png') }}"
                    class="h-28 w-28 rounded-full object-cover border-4 border-gray-300 shadow-md"
                    alt="Profile Picture"
                >
            </div>

            {{-- Info --}}
            <div class="flex-1 grid grid-cols-2 gap-x-5 items-start">
                <div class="space-y-1">
                    <p class="font-semibold text-lg">{{ $user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $user->email }}</p>
                </div>
                <div class="justify-self-end space-x-2">
                    <button
                        type="button"
                        id="uploadBtn"
                        class="text-sm px-4 py-2 rounded-md bg-white border border-gray-200 shadow hover:bg-gray-100 transition"
                    >
                        Upload new picture
                    </button>

                    <button
                        type="button"
                        id="removeBtn"
                        class="text-sm px-4 py-2 rounded-md bg-gray-100 hover:bg-red-200 hover:text-red-500 transition"
                    >
                        Remove
                    </button>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form
            action="{{ route('profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- Hidden inputs --}}
            <input type="file" name="profile_picture" id="profilePicInput" accept="image/*" class="hidden">
            <input type="hidden" name="remove_profile_picture" id="removeProfilePicture" value="0">

            {{-- Name & Email --}}
            <div class="flex gap-5">
                <div class="flex-1">
                    <label class="block font-medium mb-1">Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ $user->name }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                    >
                </div>

                <div class="flex-1">
                    <label class="block font-medium mb-1">Email</label>
                    <input
                        type="email"
                        value="{{ $user->email }}"
                        disabled
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100"
                    >
                </div>
            </div>

            <hr class="border-gray-200">

            {{-- Passwords --}}
            <div>
                <label class="block font-medium mb-1">Current Password</label>
                <input
                    type="password"
                    name="current_password"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                >
            </div>

            <div>
                <label class="block font-medium mb-1">New Password</label>
                <input
                    type="password"
                    name="new_password"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                >
            </div>

            <div>
                <label class="block font-medium mb-1">Confirm New Password</label>
                <input
                    type="password"
                    name="new_password_confirmation"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                >
            </div>

            <button
                type="submit"
                class="bg-[#B22D30] hover:bg-[#731e20] transition text-white rounded-lg shadow py-2 px-6"
            >
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
