@extends('layouts.app')

@section('title', 'Manage Admins')

@section('content')
<div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden backdrop-blur-sm"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transition-transform duration-300 lg:translate-x-0 lg:static shadow-xl">
        @include('partials.sidebar')
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50">
        @include('partials.header')

        <main class="flex-1 overflow-y-auto p-6 lg:p-10 space-y-6">
            <!-- Header Section -->
            <section class="rounded-3xl bg-white border border-slate-200 shadow-sm p-6 lg:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-black text-slate-900">Manage Admins 👑</h1>
                        <p class="mt-2 text-sm text-slate-500">Manage admin user accounts. Only super admins can edit or delete admin accounts.</p>
                    </div>
                    <a href="{{ route('admin.manage-admins.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition-colors duration-200 shadow-md hover:shadow-lg active:scale-95 whitespace-nowrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add New Admin
                    </a>
                </div>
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
                    <h2 class="text-lg font-bold text-slate-900">Admin Users</h2>
                    <span class="text-xs font-semibold text-slate-500">Total: {{ $admins->total() }}</span>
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
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-violet-50 text-violet-700">
                                            {{ ucfirst($admin->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $admin->created_at?->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end items-center gap-2">
                                            @if($canManageAdmins)
                                                <a href="{{ route('admin.platform-control.edit', $admin) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 font-semibold">Edit</a>
                                                @if(auth()->id() !== $admin->id)
                                                    <form method="POST" action="{{ route('admin.platform-control.destroy', $admin) }}" onsubmit="return confirm('Are you sure you want to delete this admin account? This action cannot be undone.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-semibold">Delete</button>
                                                    </form>
                                                @else
                                                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-400 font-semibold cursor-not-allowed" title="You cannot delete your own account">Delete</span>
                                                @endif
                                            @else
                                                <span class="text-xs text-slate-400">Super admin only</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">No admin records found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $admins->withQueryString()->links() }}
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
