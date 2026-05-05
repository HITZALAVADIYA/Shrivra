<!-- ================= Top Header ================= -->
<header
    class="h-20 flex items-center justify-between px-6 lg:px-10
           bg-white/80 backdrop-blur-xl border-b border-slate-200
           sticky top-0 z-50"
>

    <!-- ===== Left Section ===== -->
    <div class="flex items-center gap-6">
        <!-- Sidebar Toggle -->
        <button
            @click="$dispatch('toggle-sidebar')"
            class="lg:hidden p-2 text-slate-500 hover:bg-slate-100 rounded-xl transition-all"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">
                Dashboard Overview
            </h2>
            <p class="hidden sm:block text-xs font-medium text-slate-400 mt-0.5">
                @auth
                    Welcome back, {{ Auth::user()->name }} 👋
                @endauth
            </p>
        </div>
    </div>

    <!-- ===== Right Section ===== -->
    <div class="flex items-center gap-3 sm:gap-6">

        <!-- Status Indicator -->
        <div
            class="hidden md:flex items-center gap-2.5 px-4 py-2
                   bg-emerald-50 border border-emerald-100/50 rounded-2xl"
        >
            <span class="relative flex h-2.5 w-2.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
            </span>
            <span class="text-xs font-bold text-emerald-700">
                Systems Live
            </span>
        </div>

        <!-- Quick Action -->
        <button
            class="hidden md:flex items-center px-5 py-2.5 text-sm font-bold text-white
                   bg-slate-900 rounded-xl hover:bg-slate-800
                   focus:outline-none focus:ring-4 focus:ring-slate-200
                   shadow-xl shadow-slate-200 transition-all"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                      d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Quick Action
        </button>

        <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>

        @auth
        <div class="relative" x-data="{ open: false }">

            <!-- Trigger -->
            <button
                type="button"
                @click.stop="open = !open"
                class="flex items-center gap-3 p-1 rounded-full
                       hover:bg-slate-50 transition-all
                       border border-transparent hover:border-slate-100"
            >
                <div class="h-10 w-10 rounded-full overflow-hidden
                            border-2 border-white shadow-sm ring-1 ring-slate-100">
                    <img
                        src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff"
                        class="h-full w-full object-cover"
                    >
                </div>

                <svg
                    class="w-4 h-4 text-slate-400 transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Dropdown -->
            <div
                x-cloak
                x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute right-0 mt-3 w-64 bg-white
                       rounded-2xl shadow-2xl border border-slate-100
                       z-50"
            >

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
                   @click="open = false">
                    Admin Dashboard
                </a>
                @endif

                <a href="{{ route('profile') }}"
                   class="block px-5 py-3 text-sm hover:bg-slate-50"
                   @click="open = false">
                    Public Profile
                </a>

                <a href="{{ route('settings') }}"
                   class="block px-5 py-3 text-sm hover:bg-slate-50"
                   @click="open = false">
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
        @endauth
    </div>
</header>
