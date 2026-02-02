<script src="https://cdn.tailwindcss.com"></script>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ __('System User Management') }}
            </h2>
            <a href="{{ route('dashboard') }}" class="text-xs font-black uppercase bg-gray-100 px-4 py-2 rounded-lg border hover:bg-gray-200 transition">
                ← Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            {{-- Alerts --}}
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-600 text-white font-bold rounded-xl shadow-md">
                ✅ {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 bg-red-600 text-white font-bold rounded-xl shadow-md">
                ❌ {{ session('error') }}
            </div>
            @endif

            <div class="bg-white shadow-sm rounded-2xl border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b">
                            <th class="p-4">User ID</th>
                            <th class="p-4">Name & Status</th>
                            <th class="p-4">Email Address</th>
                            <th class="p-4">Current Role</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 text-sm text-gray-400 font-mono">#{{ $user->id }}</td>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">{{ $user->name }}</div>
                                @if($user->id === 1)
                                <span class="text-[9px] font-black text-blue-600 uppercase flex items-center">
                                    👑 System Owner
                                </span>
                                @endif
                            </td>
                            <td class="p-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="p-4">
                                @if($user->is_admin)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-black uppercase border border-green-200">
                                    Admin
                                </span>
                                @else
                                <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-[10px] font-black uppercase border border-gray-200">
                                    Customer
                                </span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                @if($user->id !== 1)
                                {{-- Matches route('admin.toggle') in web.php --}}
                                <form action="{{ route('admin.toggle', $user->id) }}" method="POST" onsubmit="return confirm('Change permissions for {{ $user->name }}?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg text-[10px] font-black uppercase border-2 transition-all {{ $user->is_admin ? 'border-red-600 text-red-600 hover:bg-red-600 hover:text-white' : 'border-teal-600 text-teal-600 hover:bg-teal-600 hover:text-white' }}">
                                        {{ $user->is_admin ? 'Demote to Customer' : 'Make Admin' }}
                                    </button>
                                </form>
                                @else
                                <span class="text-[10px] font-black text-gray-300 uppercase italic">Protected</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-xl">
                <div class="flex">
                    <div class="flex-shrink-0 text-blue-500">
                        ℹ️
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-blue-700 font-medium">
                            <strong>Admin Privileges:</strong> Users promoted to Admin can manage furniture inventory, post workshop updates, and approve customer testimonials. The System Owner (ID 1) cannot be demoted.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>