<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Membership Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">

                @if(session('success'))
                <div class="mb-4 text-green-600">
                    {{ session('success') }}
                </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-gray-700 border border-gray-200 rounded-lg">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium">Name</th>
                                <th class="px-4 py-3 text-left font-medium">Email</th>
                                <th class="px-4 py-3 text-center font-medium">Membership</th>
                                <th class="px-4 py-3 text-center font-medium">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ $user->name }}
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $user->email }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block px-2 py-0.5 text-xs rounded border
                            @if($user->membership_type === 'A') border-blue-300 text-blue-600
                            @elseif($user->membership_type === 'B') border-amber-300 text-amber-600
                            @else border-emerald-300 text-emerald-600
                            @endif">
                                        {{ $user->membership_type }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PUT')

                                        <select name="membership_type"
                                            class="appearance-none border border-gray-300 rounded px-2 pr-6 py-1 text-xs focus:ring focus:ring-indigo-100">
                                            <option value="A" @selected($user->membership_type === 'A')>A</option>
                                            <option value="B" @selected($user->membership_type === 'B')>B</option>
                                            <option value="C" @selected($user->membership_type === 'C')>C</option>
                                        </select>

                                        <button
                                            class="px-3 py-1 text-xs border border-gray-300 rounded hover:bg-gray-100 transition">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                                    No users found
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>