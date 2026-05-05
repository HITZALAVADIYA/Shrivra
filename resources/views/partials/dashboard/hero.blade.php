<!-- Welcome Hero -->
<section class="relative group">
    <div class="absolute inset-0 bg-indigo-600 rounded-[2rem] translate-y-2 blur-2xl opacity-10 group-hover:opacity-20 transition-opacity"></div>
    <div class="relative overflow-hidden rounded-[2rem] bg-indigo-600 shadow-2xl shadow-indigo-200 border border-indigo-500/50">
        <!-- Pattern Overlay -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');"></div>
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>

        <div class="relative px-8 py-10 md:px-14 md:py-14 flex flex-col md:flex-row items-center justify-between gap-10">
            <div class="space-y-6 max-w-2xl text-center md:text-left">
                <div class="inline-flex items-center px-3 py-1 bg-white/10 backdrop-blur-md rounded-full border border-white/20 text-indigo-50 text-[10px] font-bold uppercase tracking-widest">
                   
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight leading-[1.1]">
                    Welcome back, <span class="text-indigo-200">{{ Auth::check() ? Auth::user()->name : 'Guest' }}!</span> 👋
                </h1>
                <p class="text-indigo-100/80 text-lg leading-relaxed font-medium">
                    @if(Auth::check())
                        @if(Auth::user()->role === 'admin')
                            Your event performance is up by <span class="text-white font-bold">{{ $avgGrowth ?? 0 }}%</span> this week. Check your latest participant registrations below.
                        @else
                            You have joined <span class="text-white font-bold">{{ $joinedEvents->count() }}</span> events. Discover more exciting events to participate in.
                        @endif
                    @else
                        Discover amazing events and connect with like-minded people. Join our community today!
                    @endif
                </p>
                <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-2">
                    @if(Auth::check())
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.event.add') }}" class="inline-flex items-center px-7 py-4 text-sm font-extrabold text-indigo-700 bg-white rounded-2xl shadow-xl shadow-indigo-900/20 hover:bg-indigo-50 hover:-translate-y-1 transition-all active:scale-95">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Create New Event
                            </a>
                            <button class="inline-flex items-center px-7 py-4 text-sm font-bold text-white bg-indigo-500/30 backdrop-blur-md border border-indigo-400/40 rounded-2xl hover:bg-indigo-500/50 transition-all focus:outline-none">
                                View Reports
                            </button>
                        @else
                            <a href="{{ route('events.index') }}" class="inline-flex items-center px-7 py-4 text-sm font-extrabold text-indigo-700 bg-white rounded-2xl shadow-xl shadow-indigo-900/20 hover:bg-indigo-50 hover:-translate-y-1 transition-all active:scale-95">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Browse Events
                            </a>
                            <a href="{{ route('profile') }}" class="inline-flex items-center px-7 py-4 text-sm font-bold text-white bg-indigo-500/30 backdrop-blur-md border border-indigo-400/40 rounded-2xl hover:bg-indigo-500/50 transition-all focus:outline-none">
                                My Profile
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-7 py-4 text-sm font-extrabold text-indigo-700 bg-white rounded-2xl shadow-xl shadow-indigo-900/20 hover:bg-indigo-50 hover:-translate-y-1 transition-all active:scale-95">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-7 py-4 text-sm font-bold text-white bg-indigo-500/30 backdrop-blur-md border border-indigo-400/40 rounded-2xl hover:bg-indigo-500/50 transition-all focus:outline-none">
                            Get Started
                        </a>
                    @endif
                </div>
            </div>
            <div class="hidden md:block relative">
                <div class="p-10 bg-white/10 backdrop-blur-2xl rounded-3xl border border-white/20 shadow-2xl -rotate-6">
                    <svg class="w-24 h-24 text-white drop-shadow-lg" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 9h-2V7h-2v5H6v2h2v5h2v-5h2v-2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>
