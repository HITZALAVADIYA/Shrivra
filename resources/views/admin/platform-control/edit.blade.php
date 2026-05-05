@extends('layouts.app')

@section('title', 'Edit Account')

@section('content')
<div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden backdrop-blur-sm"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transition-transform duration-300 lg:translate-x-0 lg:static shadow-xl">
        @include('partials.sidebar')
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50">
        @include('partials.header')

        <main class="flex-1 overflow-y-auto p-6 lg:p-10">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Account ✏️</h1>
                    <p class="text-sm text-slate-500 mt-2">{{ $targetUser->email }}</p>
                </div>
                <a href="{{ route('admin.platform-control.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm font-semibold transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Users
                </a>
            </div>

            <!-- Alert Messages -->
            @if(session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 text-red-800 px-6 py-4 flex items-start gap-4">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-6v-2m0 0V7a2 2 0 012-2h2.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2h-3m0 0V9m0 0V7a2 2 0 00-2-2H9.414a1 1 0 00-.707.293L3.293 10.586A1 1 0 003 11.293V19a2 2 0 002 2h3m0 0h6"/>
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 text-red-800 px-6 py-4 flex items-start gap-4">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-6v-2m0 0V7a2 2 0 012-2h2.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2h-3m0 0V9m0 0V7a2 2 0 00-2-2H9.414a1 1 0 00-.707.293L3.293 10.586A1 1 0 003 11.293V19a2 2 0 002 2h3m0 0h6"/>
                    </svg>
                    <span class="font-medium">{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Edit Form Card -->
            <div class="max-w-2xl">
                <section class="rounded-3xl bg-white border border-slate-200 shadow-sm p-8">
                    <form method="POST" action="{{ route('admin.platform-control.update', $targetUser) }}" class="space-y-7">
                        @csrf
                        @method('PUT')

                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-slate-900 mb-2.5">Full Name</label>
                            <input 
                                id="name" 
                                name="name" 
                                type="text" 
                                placeholder="Enter user's full name"
                                value="{{ old('name', $targetUser->name) }}" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 placeholder-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none transition-colors duration-200 font-medium"
                            >
                            @error('name')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-slate-900 mb-2.5">Email Address</label>
                            <input 
                                id="email" 
                                name="email" 
                                type="email" 
                                placeholder="user@example.com"
                                value="{{ old('email', $targetUser->email) }}" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 placeholder-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none transition-colors duration-200 font-medium"
                            >
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Role Field -->
                        <div>
                            <label for="role" class="block text-sm font-bold text-slate-900 mb-2.5">User Role</label>
                            <div class="relative">
                                <select 
                                    id="role" 
                                    name="role" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none transition-colors duration-200 font-medium appearance-none cursor-pointer"
                                    {{ !$canManageAdmins ? 'disabled' : '' }}
                                >
                                    <option value="user" {{ old('role', $targetUser->role) === 'user' ? 'selected' : '' }}>👤 Regular User</option>
                                    <option value="admin" {{ old('role', $targetUser->role) === 'admin' ? 'selected' : '' }}>👑 Administrator</option>
                                </select>
                                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                </svg>
                            </div>
                            @if(!$canManageAdmins)
                                <input type="hidden" name="role" value="{{ old('role', $targetUser->role) }}">
                                <p class="mt-2.5 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 font-medium">🔒 Only super admin can change admin roles.</p>
                            @endif
                            @error('role')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Field -->
                        <div>
                            <label for="status" class="block text-sm font-bold text-slate-900 mb-2.5">Account Status</label>
                            <div class="relative">
                                <select 
                                    id="status" 
                                    name="status" 
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none transition-colors duration-200 font-medium appearance-none cursor-pointer"
                                >
                                    <option value="active" {{ old('status', $targetUser->status ?? 'active') === 'active' ? 'selected' : '' }}>🟢 Active</option>
                                    <option value="inactive" {{ old('status', $targetUser->status ?? 'active') === 'inactive' ? 'selected' : '' }}>🔴 Inactive</option>
                                </select>
                                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                </svg>
                            </div>
                            @error('status')
                                <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-slate-100">
                            <button 
                                type="submit" 
                                class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg active:scale-95"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Save Changes
                            </button>
                            <a 
                                href="{{ route('admin.platform-control.index') }}" 
                                class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Cancel
                            </a>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
</div>
@endsection
