<!-- Sidebar Navigation Content -->
<div class="flex flex-col h-full">
    <!-- Sidebar Header -->
    <div class="flex items-center justify-between h-20 px-8 border-b border-slate-100 bg-white">
        <div class="flex items-center gap-3">
            <!-- Logo Image -->
            <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center shadow-lg">
                @if(file_exists(public_path('logo.png')))
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-indigo-600 to-violet-700 flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                @endif
            </div>
            <div>
                <h1 class="font-black text-slate-900 leading-none text-lg">shrivra ⚡</h1>
                <span class="text-[10px] uppercase tracking-widest font-bold text-slate-400">Workspace 💼</span>
            </div>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden p-2 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Sidebar Navigation -->
    <nav class="flex-1 px-4 py-8 space-y-1.5 overflow-y-auto">
        <p class="px-4 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">Main Menu</p>

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
            <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                <span class="text-lg">🏠</span>
            </div>
            <span class="tracking-tight">Dashboard</span>
        </a>

        <!-- Create Event -->
        <a href="{{ route('admin.event.add') }}" 
           class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('admin.event.add') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
            <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                <span class="text-lg">➕</span>
            </div>
            <span class="tracking-tight">Create Event</span>
        </a>

        <!-- Participants -->
        <a href="{{ route('events.index') }}" 
           class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('events.index') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
            <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                <span class="text-lg">👥</span>
            </div>
            <span class="tracking-tight">Participants</span>
        </a>

        <!-- Analytics -->
        <a href="{{ route('admin.events.analytics') }}" 
           class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('admin.events.analytics') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
            <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                <span class="text-lg">💎</span>
            </div>
            <span class="tracking-tight">Analytics</span>
            <span class="ml-auto bg-indigo-100 text-indigo-600 text-[9px] font-black px-2 py-0.5 rounded-full uppercase tracking-tighter">New</span>
        </a>

        <!-- Event Reports -->
        <a href="{{ route('admin.reports.index') }}" 
           class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('admin.reports.*') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
            <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                <span class="text-lg">📊</span>
            </div>
            <span class="tracking-tight">Event Reports</span>
            <span class="ml-auto bg-green-100 text-green-600 text-[9px] font-black px-2 py-0.5 rounded-full uppercase tracking-tighter">Beta</span>
        </a>

        @auth
            @if(Auth::user()->role === 'admin')
            <div class="pt-8 mt-8 border-t border-slate-100">
                <p class="px-4 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">Admin Management</p>
                
                <!-- Manage Admins -->
                <a href="{{ route('admin.manage-admins.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('admin.manage-admins.*') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
                    <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                        <span class="text-lg">👑</span>
                    </div>
                    <span class="tracking-tight">Manage Admin</span>
                </a>

                <!-- Manage Users -->
                <a href="{{ route('admin.manage-users.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('admin.manage-users.*') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
                    <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                        <span class="text-lg">👥</span>
                    </div>
                    <span class="tracking-tight">Manage User</span>
                </a>
            </div>
            @endif
        @endauth

        <div class="pt-8 mt-8 border-t border-slate-100">
            <p class="px-4 mb-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]">System</p>
            
            <!-- Settings -->
            <a href="{{ route('settings') }}" 
               class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-2xl transition-all group nav-item-hover {{ request()->routeIs('settings') ? 'sidebar-active' : 'text-slate-500 hover:bg-slate-50 hover:text-indigo-600' }}">
                <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 transition-all duration-300 nav-icon-bg">
                    <span class="text-lg">⚙️</span>
                </div>
                <span class="tracking-tight">Settings</span>
            </a>
        </div>
    </nav>
    
    <!-- Sidebar Footer -->
    <div class="p-4 bg-slate-50 m-4 rounded-[2rem] border border-slate-100">
        <div x-data="{ profileOpen: false }" class="relative">
            <button @click="profileOpen = !profileOpen" class="w-full flex items-center gap-3 mb-4 focus:outline-none">
                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white text-xs font-black shadow-lg shadow-indigo-100">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden flex-1 text-left">
                    <p class="text-xs font-black text-slate-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-bold text-slate-400">Premium Plan</p>
                </div>
                <svg class="w-4 h-4 text-slate-400 transition-transform" :class="{ 'rotate-180': profileOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="profileOpen" x-transition class="absolute bottom-full left-0 right-0 mb-2 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50">
                <div class="px-5 py-3 border-b">
                    <p class="text-sm font-bold text-slate-900 truncate">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-slate-400 truncate">
                        {{ Auth::user()->email }}
                    </p>
                </div>
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-5 py-3 text-sm hover:bg-slate-50"
                   @click="profileOpen = false">
                    Admin Dashboard
                </a>
                @endif
                <a href="{{ route('profile') }}"
                   class="block px-5 py-3 text-sm hover:bg-slate-50"
                   @click="profileOpen = false">
                    Public Profile
                </a>
                <a href="{{ route('settings') }}"
                   class="block px-5 py-3 text-sm hover:bg-slate-50"
                   @click="profileOpen = false">
                    Security Settings
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full text-left px-5 py-3 text-sm text-red-600 hover:bg-red-50"
                    >
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
