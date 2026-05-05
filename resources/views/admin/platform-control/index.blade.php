@extends('layouts.app')

@section('title', 'Platform Control')

@section('content')
<div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden backdrop-blur-sm"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transition-transform duration-300 lg:translate-x-0 lg:static shadow-xl">
        @include('partials.sidebar')
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50">
        @include('partials.header')

        <main class="flex-1 overflow-y-auto p-6 lg:p-10 space-y-6">
            <section class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6 lg:p-8">
                <h1 class="text-2xl lg:text-3xl font-black text-slate-900">Platform Control 🛠️</h1>
                <p class="mt-2 text-sm text-slate-500">Manage admins and users from a single control panel.</p>
            </section>

            @if(session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-2xl border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 text-red-700 px-4 py-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Admin Management</h2>
                    <span class="text-xs font-semibold text-slate-500">Admins: {{ $admins->total() }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-6 py-3 font-semibold">Name</th>
                                <th class="text-left px-6 py-3 font-semibold">Email</th>
                                <th class="text-left px-6 py-3 font-semibold">Role</th>
                                <th class="text-left px-6 py-3 font-semibold">Created Date</th>
                                <th class="text-right px-6 py-3 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($admins as $admin)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 font-medium text-slate-900">{{ $admin->name }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $admin->email }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ ucfirst($admin->role) }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $admin->created_at?->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end items-center gap-2">
                                            @if($canManageAdmins)
                                                <a href="{{ route('admin.platform-control.edit', $admin) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 font-semibold">Edit</a>
                                                <form method="POST" action="{{ route('admin.platform-control.destroy', $admin) }}" onsubmit="return confirm('Delete this admin account permanently?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-semibold">Delete</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-slate-400">Super admin only</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">No records found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $admins->withQueryString()->links() }}
                </div>
            </section>

            <section class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">User Management</h2>
                    <span class="text-xs font-semibold text-slate-500">Users: {{ $users->total() }}</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="text-left px-6 py-3 font-semibold">Name</th>
                                <th class="text-left px-6 py-3 font-semibold">Email</th>
                                <th class="text-left px-6 py-3 font-semibold">Role</th>
                                <th class="text-left px-6 py-3 font-semibold">Status</th>
                                <th class="text-left px-6 py-3 font-semibold">Created Date</th>
                                <th class="text-right px-6 py-3 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ ucfirst($user->role) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ ($user->status ?? 'active') === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                            {{ ucfirst($user->status ?? 'active') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->created_at?->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end items-center gap-2">
                                            @if($user->role === 'admin' && !$canManageAdmins)
                                                <span class="text-xs text-slate-400">Super admin only</span>
                                            @else
                                                <a href="{{ route('admin.platform-control.edit', $user) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 font-semibold">Edit</a>
                                                <form method="POST" action="{{ route('admin.platform-control.destroy', $user) }}" onsubmit="return confirm('Delete this user account permanently?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-semibold">Delete</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.platform-control.toggle-status', $user) }}" onsubmit="return confirm('Change status for this account?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg {{ ($user->status ?? 'active') === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }} font-semibold">
                                                        {{ ($user->status ?? 'active') === 'active' ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">No records found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $users->withQueryString()->links() }}
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
