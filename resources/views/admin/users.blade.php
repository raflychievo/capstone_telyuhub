@extends('layouts.admin')

@section('title', 'Admin | Users Management')

@section('admin-content')
<div>

    {{-- Page Header --}}
    <h1 class="text-2xl font-bold mb-6">
        Registered Users
    </h1>

    {{-- Users Table --}}
    <div class="w-full bg-white rounded-2xl max-h-[600px] overflow-y-auto shadow p-6 overflow-x-auto">

        @if ($users->count())
            <table class="w-full min-w-max border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-sm uppercase">
                        <th class="p-4 text-left">#</th>
                        <th class="p-4 text-left">User</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Role</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @foreach ($users as $user)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4">
                                {{ $loop->iteration }}
                            </td>

                            {{-- Name + Avatar --}}
                            <td class="p-4 flex items-center gap-3 whitespace-nowrap">
                                <img
                                    src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}"
                                    alt="Avatar"
                                    class="w-9 h-9 rounded-full object-cover"
                                >
                                <span class="font-medium text-slate-800">
                                    {{ $user->name }}
                                </span>
                            </td>

                            {{-- Email --}}
                            <td class="p-4 text-slate-600 whitespace-nowrap">
                                {{ $user->email }}
                            </td>

                            {{-- Role --}}
                            <td class="p-4 whitespace-nowrap">
                                @if ($user->isAdmin())
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                 bg-green-100 text-green-700">
                                        Admin
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                 bg-indigo-100 text-indigo-700">
                                        User
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="text-center py-14 text-slate-500">
                No users found.
            </div>
        @endif

    </div>
</div>
@endsection
