@extends('layouts.app')

@section('content')
<div 
    class="flex min-h-screen bg-[#f8fafc] w-full" 
    x-data="{ sidebarOpen: false, profileDropdown: false }"
>
    <!-- Custom Styles for Premium Look -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-soft: #eef2ff;
            --accent: #10b981;
            --text-dark: #0f172a;
            --border: #e2e8f0;
            --shadow-card: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --shadow-premium: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        body { font-family: 'Inter', sans-serif; letter-spacing: -0.01em; margin: 0; padding: 0; }

        /* Remove potential top-spacing from parent layouts */
        .min-h-screen { margin-top: 0 !important; }

        .glass-header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .sidebar-active {
            background: var(--primary-soft) !important;
            color: var(--primary) !important;
        }
        
        .sidebar-active .nav-icon-bg {
            background: white !important;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.1);
        }

        .stat-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-premium);
        }

        .dropdown-animate {
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            transform: translateY(12px);
            opacity: 0;
            visibility: hidden;
        }
        .dropdown-animate.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }
        
        .hero-pattern {
            background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
        }

        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(-6deg); }
            50% { transform: translateY(-15px) rotate(-2deg); }
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Nav specific hover effects */
        .nav-item-hover:hover .nav-icon-bg {
            transform: scale(1.1) rotate(-5deg);
            background: var(--primary-soft);
        }
    </style>

    <!-- ================= Sidebar ================= -->
    <aside
        class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transform transition-transform duration-300 lg:translate-x-0 shadow-xl lg:shadow-none"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
        @include('partials.sidebar')
    </aside>

    <!-- ================= Main Content ================= -->
    <div class="flex-1 lg:ml-72 flex flex-col transition-all duration-300">

        <!-- ===== Glass Navbar ===== -->
        <header class="h-20 glass-header flex items-center justify-between px-6 lg:px-10 sticky top-0 z-40 w-full">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                <div class="flex items-center gap-3">
                    <span class="text-2xl">⚡</span>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Admin Overview</h2>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <!-- <span class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-wider border border-emerald-100"> -->
                    <!-- <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Systems 🟢
                </span> -->
            </div>
        </header>

        <!-- ===== Flash Messages ===== -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-2xl shadow-sm flex items-center gap-4 animate-pulse mx-6 lg:mx-12 mt-6">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-bold text-green-900">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.style.display='none'" class="text-green-500 hover:text-green-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif  

        <!-- ===== Page Body ===== -->
        <main class="p-6 lg:p-12 space-y-12 overflow-x-hidden">

            <!-- Welcome Hero -->
            <section class="relative group">
                <div class="absolute inset-0 bg-indigo-600 rounded-[2.5rem] translate-y-3 blur-3xl opacity-10 group-hover:opacity-20 transition-opacity duration-500"></div>
                <div class="relative overflow-hidden rounded-[2.5rem] bg-indigo-600 shadow-2xl shadow-indigo-200 border border-indigo-500/50">
                    <div class="absolute inset-0 opacity-[0.05] hero-pattern"></div>
                    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-[30rem] h-[30rem] bg-white/10 rounded-full blur-[100px]"></div>

                    <div class="relative px-8 py-12 md:px-16 md:py-16 flex flex-col md:flex-row items-center justify-between gap-12">
                        <div class="space-y-8 max-w-2xl text-center md:text-left">
                            <div class="inline-flex items-center px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 text-indigo-50 text-[10px] font-black uppercase tracking-[0.15em] gap-2">
                                <span>🚀</span> Platform Updates Live
                            </div>
                            <h1 class="text-4xl md:text-6xl font-black text-white tracking-tighter leading-tight">
                                Welcome back, <br/>
                                <span class="text-indigo-200 underline decoration-indigo-300 decoration-8 underline-offset-4">{{ Auth::check() ? Auth::user()->name : 'Guest' }}!</span> 👋✨
                            </h1>
                            <p class="text-indigo-100/90 text-xl leading-relaxed font-medium">
                                Growth is up by <span class="text-white font-black underline decoration-4 decoration-indigo-400">46%</span> this week.
                            </p>
                            <div class="flex flex-wrap justify-center md:justify-start gap-5 pt-4">
                                <a href="{{ route('admin.event.add') }}" class="inline-flex items-center px-8 py-4 text-sm font-black text-indigo-700 bg-white rounded-2xl shadow-2xl shadow-indigo-900/20 hover:bg-indigo-50 hover:-translate-y-1 transition-all active:scale-95 group">
                                    <svg class="w-5 h-5 mr-3 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    Create New Event
                                </a>
                                <a href="{{ route('admin.events.analytics') }}" class="inline-flex items-center px-8 py-4 text-sm font-black text-white bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl hover:bg-white/20 transition-all focus:outline-none gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Analytics
                                </a>
                                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-8 py-4 text-sm font-black text-white bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl hover:bg-white/20 transition-all focus:outline-none gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Event Reports
                                </a>
                            </div>
                        </div>
                        <div class="hidden lg:block relative animate-float">
                            <div class="p-12 bg-white/10 backdrop-blur-3xl rounded-[3rem] border border-white/20 shadow-2xl">
                                <span class="text-8xl block filter drop-shadow-2xl">🎉</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>  

            <!-- Statistics Grid -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Stat Card 1 -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200/50 hover:border-indigo-200 transition-all duration-300 group stat-card">
                    <div class="flex justify-between items-start mb-8">
                        <div class="p-4 bg-indigo-50 text-indigo-600 rounded-[1.5rem] shadow-inner group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="flex items-center text-[10px] font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-100 uppercase tracking-widest">🔥 Growth</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Events</p>
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter counter" data-target="{{ $managedEvents->count() ?? 0 }}">0</h3>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200/50 hover:border-emerald-200 transition-all duration-300 group stat-card">
                    <div class="flex justify-between items-start mb-8">
                        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-[1.5rem] shadow-inner group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <span class="flex items-center text-[10px] font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-100 uppercase tracking-widest">📈 Active</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Participants</p>
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter counter" data-target="{{ $managedEvents->sum(fn($event) => $event->users->count()) ?? 0 }}">0</h3>
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200/50 hover:border-amber-200 transition-all duration-300 group stat-card">
                    <div class="flex justify-between items-start mb-8">
                        <div class="p-4 bg-amber-50 text-amber-600 rounded-[1.5rem] shadow-inner group-hover:bg-amber-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="flex items-center text-[10px] font-black text-amber-600 bg-amber-50 px-3 py-1.5 rounded-full border border-amber-100 uppercase tracking-widest">⏳ Upcoming</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Live Now</p>
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter counter" data-target="{{ $managedEvents->where('date', '>=', now())->count() ?? 0 }}">0</h3>
                    </div>
                </div>

                <!-- Stat Card 4 -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200/50 hover:border-violet-200 transition-all duration-300 group stat-card">
                    <div class="flex justify-between items-start mb-8">
                        <div class="p-4 bg-violet-50 text-violet-600 rounded-[1.5rem] shadow-inner group-hover:bg-violet-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <span class="flex items-center text-[10px] font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-100 uppercase tracking-widest">🚀 Success</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Platform Avg</p>
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter">29.4%</h3>
                    </div>
                </div>
            </section>

            <!-- Events Section -->
            <section class="space-y-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-slate-200 flex items-center justify-center text-2xl">
                            📅
                        </div>
                        <div>
                            <h3 class="text-3xl font-black text-slate-900 tracking-tight">Workspace Creations</h3>
                            <p class="text-sm font-semibold text-slate-400 mt-1">Manage your activities and user registrations.</p>
                        </div>
                    </div>

                    <!-- FILTERS -->
                    <div class="flex bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm gap-1">
                        <a href="{{ route('admin.dashboard', ['filter' => 'all']) }}"
                           class="px-6 py-2.5 text-xs font-black rounded-xl transition-all
                           {{ ($filter ?? 'all') === 'all' ? 'text-indigo-600 bg-indigo-50 shadow-sm' : 'text-slate-500 hover:bg-slate-50' }}">
                            Show All
                        </a>
                        <a href="{{ route('admin.dashboard', ['filter' => 'active']) }}"
                           class="px-6 py-2.5 text-xs font-black rounded-xl transition-all
                           {{ ($filter ?? '') === 'active' ? 'text-indigo-600 bg-indigo-50 shadow-sm' : 'text-slate-500 hover:bg-slate-50' }}">
                            Active
                        </a>
                    </div>
                </div>

                <!-- Event Grid -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-10 pb-12">
                    @forelse($managedEvents as $event)
                        <div class="group bg-white rounded-[3rem] border border-slate-200/50 p-10 hover:shadow-2xl hover:shadow-indigo-900/5 hover:border-indigo-300 transition-all duration-500 relative overflow-hidden flex flex-col">
                            <div class="absolute top-0 right-0 w-40 h-40 bg-indigo-50 rounded-full -mr-20 -mt-20 opacity-0 group-hover:opacity-100 transition-opacity duration-700 blur-2xl"></div>
                            
                            <div class="relative flex items-start justify-between mb-8">
                                <div class="flex gap-6">
                                    <div class="flex-shrink-0 w-20 h-20 rounded-[1.75rem] bg-slate-900 flex items-center justify-center text-white font-black text-3xl shadow-2xl rotate-3 group-hover:rotate-0 transition-transform duration-500">
                                        {{ strtoupper(substr($event->title, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="text-2xl font-black text-slate-900 group-hover:text-indigo-600 transition-colors leading-tight">{{ $event->title }}</h4>
                                        <div class="flex flex-wrap items-center gap-3 mt-4">
                                            <!-- <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-50 text-slate-500 border border-slate-100">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/></svg>
                                                #{{ $event->id }}
                                            </span> -->
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM6 8a2 2 0 11-4 0 2 2 0 014 0zM11 18a6 6 0 01-12 0c0-3.314 2.686-6 6-6 3.314 0 6 2.686 6 6z"/></svg>
                                                {{ $event->users->count() }} Joined
                                            </span>
                                            @if(is_null($event->event_date))
                                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-100">📝 Draft</span>
                                            @else
                                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-black uppercase bg-indigo-50 text-indigo-700 border border-indigo-100">⚡ Active</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('admin.event.destroy', $event) }}" onsubmit="return confirm('Delete this event permanently?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-3 text-slate-300 hover:text-red-600 hover:bg-red-50 rounded-2xl transition-all">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <p class="text-lg font-medium text-slate-500 leading-relaxed line-clamp-2 mb-10">
                                {{ $event->description }}
                            </p>

                            <div class="mt-auto pt-8 border-t border-slate-100 flex items-center justify-between gap-6">
                                <a href="{{ route('admin.event.edit', $event) }}" class="flex items-center gap-3 px-8 py-3.5 text-sm font-bold text-slate-600 hover:bg-slate-50 rounded-2xl transition-all border border-transparent hover:border-slate-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Edit Details
                                </a>
                                <a href="{{ route('events.show', $event) }}" class="flex items-center gap-3 px-10 py-4 text-sm font-black text-white bg-indigo-600 rounded-[1.25rem] hover:bg-indigo-700 shadow-xl shadow-indigo-200 active:scale-95 transition-all">
                                    Manage Event
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white rounded-[4rem] border-2 border-dashed border-slate-200 p-24 text-center">
                            <div class="w-28 h-28 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
                                <span class="text-6xl">🔭</span>
                            </div>
                            <h3 class="text-3xl font-black text-slate-900 mb-4">No Managed Events Found</h3>
                            <p class="text-lg font-medium text-slate-500 mb-12 max-w-md mx-auto">Your workspace is currently empty. Let's launch your first professional activity together!</p>
                            <a href="{{ route('admin.event.add') }}" class="inline-flex items-center px-12 py-5 bg-indigo-600 text-white font-black rounded-3xl hover:bg-indigo-700 transition-all shadow-2xl shadow-indigo-200 gap-4">
                                <span class="text-lg">🚀 Launch Event Now</span>
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>
        </main>
    </div>
</div>

<script>
    // Logic for Animated Statistics Counters
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.counter');
        
        const animateCounter = (counter) => {
            const target = +counter.getAttribute('data-target');
            if (isNaN(target)) return;
            
            const duration = 2000; // ms
            const startTime = performance.now();

            const updateCount = (currentTime) => {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Ease out expo function for premium feel
                const easeOut = 1 - Math.pow(1 - progress, 4);
                const currentCount = Math.floor(easeOut * target);
                
                counter.innerText = currentCount.toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            requestAnimationFrame(updateCount);
        };

        counters.forEach(counter => animateCounter(counter));
    });
</script>
@endsection