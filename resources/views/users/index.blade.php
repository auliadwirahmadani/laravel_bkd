@extends('layout.app')

@section('title', 'Daftar User')

@section('content')
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h1 class="text-xl font-semibold mb-4">Daftar User</h1>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="py-3 px-4 font-medium text-gray-600 w-16">No</th>
                        <th class="py-3 px-4 font-medium text-gray-600">Nama</th>
                        <th class="py-3 px-4 font-medium text-gray-600">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3 px-4 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="py-3 px-4">
                                @if ($user->role === 'admin')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        Admin
                                    </span>
                                @elseif ($user->role === 'operator')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        Operator
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        User
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 px-4 text-center text-gray-500">
                                Data user masih kosong.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
