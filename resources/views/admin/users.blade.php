<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    {{ __('System User Management') }}
                </h2>
                <p class="text-xs text-gray-500">Manage partner admin access for Watamu Rattan Furniture</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-xs font-black uppercase bg-gray-100 px-4 py-2 rounded-lg border hover:bg-gray-200 transition self-start sm:self-auto">
                ← Back to Dashboard
            </a>
        </div>
    </x-slot>

    @php
    $userCollection = collect($users ?? []);
    $totalUsers = $userCollection->count();
    $adminCount = $userCollection->filter(fn($u) => (int) $u->id === 1 || !empty($u->is_admin))->count();
    $customerCount = max(0, $totalUsers - $adminCount);
    @endphp

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Alerts --}}
            @if(session('success'))
            <div class="p-4 bg-green-600 text-white font-bold rounded-xl shadow-md">
                ✅ {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="p-4 bg-red-600 text-white font-bold rounded-xl shadow-md">
                ❌ {{ session('error') }}
            </div>
            @endif

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Total Users</p>
                    <p class="text-2xl font-black text-gray-800 mt-1">{{ $totalUsers }}</p>
                </div>
                <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Admins (incl. Owner)</p>
                    <p class="text-2xl font-black text-teal-700 mt-1">{{ $adminCount }}</p>
                </div>
                <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm">
                    <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Customers</p>
                    <p class="text-2xl font-black text-gray-600 mt-1">{{ $customerCount }}</p>
                </div>
            </div>

            {{-- Search & Role Filter --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row gap-3 justify-between items-stretch sm:items-center">
                    <input type="text" id="userSearch" placeholder="🔍 Search by name or email..." class="border border-gray-300 rounded-lg px-3.5 py-2 text-sm w-full sm:w-72">
                    <select id="roleFilter" class="border border-gray-300 rounded-lg px-3.5 py-2 text-xs font-bold uppercase text-gray-600">
                        <option value="all">All Roles</option>
                        <option value="admin">Admins</option>
                        <option value="customer">Customers</option>
                    </select>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="usersTable">
                        <thead>
                            <tr class="bg-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest border-b">
                                <th class="p-4">User ID</th>
                                <th class="p-4">Name &amp; Status</th>
                                <th class="p-4">Email Address</th>
                                <th class="p-4">Current Role</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($users as $user)
                            @php
                            $isOwner = (int) $user->id === 1;
                            $isAdmin = $isOwner || !empty($user->is_admin);
                            @endphp
                            <tr class="user-row hover:bg-gray-50 transition" data-role="{{ $isAdmin ? 'admin' : 'customer' }}">
                                <td class="p-4 text-sm text-gray-400 font-mono">#{{ $user->id }}</td>
                                <td class="p-4">
                                    <div class="font-bold text-gray-800 user-name">{{ $user->name }}</div>
                                    @if($isOwner)
                                    <span class="text-[9px] font-black text-blue-600 uppercase inline-flex items-center gap-1 mt-0.5">
                                        👑 System Owner
                                    </span>
                                    @endif
                                </td>
                                <td class="p-4 text-sm text-gray-600 user-email">{{ $user->email }}</td>
                                <td class="p-4">
                                    @if($isAdmin)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-black uppercase border border-green-200">
                                        {{ $isOwner ? 'Super Admin' : 'Admin' }}
                                    </span>
                                    @else
                                    <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-[10px] font-black uppercase border border-gray-200">
                                        Customer
                                    </span>
                                    @endif
                                </td>
                                <td class="p-4 text-right">
                                    @if(!$isOwner)
                                    <form action="{{ route('admin.toggle', $user->id) }}" method="POST" class="toggle-role-form inline-block" data-user-name="{{ $user->name }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg text-[10px] font-black uppercase border-2 transition-all {{ $isAdmin ? 'border-red-600 text-red-600 hover:bg-red-600 hover:text-white' : 'border-teal-600 text-teal-600 hover:bg-teal-600 hover:text-white' }}">
                                            {{ $isAdmin ? 'Demote to Customer' : 'Make Admin' }}
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-[10px] font-black text-gray-300 uppercase italic">Protected</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-sm text-gray-500">No users found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-xl">
                <div class="flex">
                    <div class="flex-shrink-0 text-blue-500">ℹ️</div>
                    <div class="ml-3">
                        <p class="text-xs text-blue-700 font-medium">
                            <strong>Admin Privileges:</strong> Users promoted to Admin can manage furniture inventory, post workshop updates, reply to inquiries, and approve customer testimonials. The System Owner (ID 1) cannot be demoted.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const searchInput = document.getElementById('userSearch');
        const roleFilter = document.getElementById('roleFilter');

        function filterUsers() {
            const q = (searchInput?.value || '').toLowerCase().trim();
            const role = roleFilter?.value || 'all';
            document.querySelectorAll('.user-row').forEach(row => {
                const name = (row.querySelector('.user-name')?.innerText || '').toLowerCase();
                const email = (row.querySelector('.user-email')?.innerText || '').toLowerCase();
                const rowRole = row.dataset.role || 'customer';
                const matchesQuery = !q || name.includes(q) || email.includes(q);
                const matchesRole = role === 'all' || rowRole === role;
                row.style.display = (matchesQuery && matchesRole) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', filterUsers);
        roleFilter?.addEventListener('change', filterUsers);

        document.querySelectorAll('.toggle-role-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const name = this.dataset.userName || 'this user';
                if (!confirm(`Change permissions for ${name}?`)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</x-app-layout>