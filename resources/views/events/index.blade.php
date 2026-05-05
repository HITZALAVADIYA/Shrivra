<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Events - shrivra</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-soft: #eef2ff;
            --accent: #10b981;
            --text-dark: #0f172a;
            --text-main: #334155;
            --text-muted: #64748b;
            --bg-page: #f8fafc;
            --glass: rgba(255, 255, 255, 0.9);
            --border: #e2e8f0;
            --shadow-card: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-dropdown: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
        }

        /* --- NAVBAR & BRANDING --- */
        .navbar {
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            text-decoration: none;
        }

        .brand h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.06em;
            text-transform: lowercase;
        }

        .brand-emoji {
            font-size: 1.25rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* --- PROFILE DROPDOWN --- */
        .user-nav {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.4rem 0.75rem 0.4rem 0.4rem;
            border-radius: 2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            background: white;
            border: 1px solid var(--border);
        }

        .profile-trigger:hover {
            border-color: var(--primary-light);
            background: var(--primary-soft);
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .user-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            width: 220px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            box-shadow: var(--shadow-dropdown);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }

        .dropdown-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 1rem;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        .dropdown-header p { font-size: 0.7rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 2px; }
        .dropdown-header span { font-size: 0.875rem; font-weight: 700; color: var(--text-dark); display: block; overflow: hidden; text-overflow: ellipsis; }

        .dropdown-list { list-style: none; padding: 0.5rem; }
        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 0.6rem 0.75rem;
            border-radius: 0.75rem;
            color: var(--text-main);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .dropdown-item:hover { background: var(--primary-soft); color: var(--primary); }
        .dropdown-item.logout { color: #ef4444; border-top: 1px solid #f1f5f9; margin-top: 0.5rem; border-radius: 0; }

        /* --- MAIN CONTENT --- */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            width: 100%;
        }

        .back-nav { margin-bottom: 1.5rem; }
        .btn-back {
            background: transparent;
            color: var(--text-muted);
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 700;
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .btn-back:hover { background: white; color: var(--primary); border-color: var(--primary-light); box-shadow: var(--shadow-card); }

        .page-intro { margin-bottom: 3rem; }
        .page-intro h2 { font-size: 2.5rem; font-weight: 800; color: var(--text-dark); letter-spacing: -0.04em; margin-bottom: 0.5rem; }
        .page-intro p { font-size: 1.125rem; color: var(--text-muted); }

        /* --- CONTROLS --- */
        .controls-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-bottom: 3.5rem;
            align-items: center;
            justify-content: space-between;
        }

        .search-container { position: relative; flex: 1; max-width: 500px; }
        .search-container input {
            width: 100%;
            padding: 1rem 1rem 1rem 3.25rem;
            border-radius: 1rem;
            border: 1px solid var(--border);
            background: white;
            font-size: 1rem;
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .search-container input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
        .search-icon-svg { position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); width: 1.25rem; pointer-events: none; }

        .filter-tabs {
            display: flex;
            background: #f1f5f9;
            padding: 0.35rem;
            border-radius: 1rem;
            gap: 0.25rem;
            border: 1px solid var(--border);
        }

        .filter-tab {
            padding: 0.6rem 1.25rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            border: none;
            background: transparent;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .filter-tab.active { background: white; color: var(--primary); box-shadow: 0 2px 8px rgba(0,0,0,0.08); }

        /* --- GRID --- */
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2.5rem;
        }

        .event-card {
            background: white;
            border-radius: 1.75rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid var(--border);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            height: 100%;
        }

        .event-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-hover); }

        .card-header-visual { height: 140px; background: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%); position: relative; }
        .card-header-visual::after { content: ""; position: absolute; inset: 0; opacity: 0.1; background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px; }

        .date-float {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: white;
            padding: 0.6rem 0.9rem;
            border-radius: 1.1rem;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            z-index: 10;
        }
        .date-float .day { display: block; font-size: 1.5rem; font-weight: 800; color: var(--text-dark); line-height: 1; }
        .date-float .month { display: block; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--primary); margin-top: 2px; }

        .card-inner {
            padding: 2.25rem 2rem 2rem;
            display: flex;
            flex-direction: column;
            flex: 1;
            margin-top: -35px;
            background: white;
            border-radius: 2rem 2rem 0 0;
            position: relative;
        }

        .badge-row { display: flex; gap: 0.5rem; margin-bottom: 1.25rem; }
        .badge { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.35rem 0.8rem; border-radius: 0.6rem; }
        .badge-category { color: var(--primary); background: var(--primary-soft); }
        .badge-type { color: var(--accent); background: #ecfdf5; }
        .badge-featured { color: #f59e0b; background: #fffbeb; border: 1px solid #fef3c7; }

        .card-title { font-size: 1.5rem; font-weight: 800; color: var(--text-dark); line-height: 1.2; margin-bottom: 0.75rem; letter-spacing: -0.03em; }
        .card-excerpt { font-size: 0.95rem; color: var(--text-main); margin-bottom: 2rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; opacity: 0.8; }

        .info-grid { list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 2rem; padding-top: 1.5rem; border-top: 1px solid #f1f5f9; }
        .info-item { display: flex; align-items: flex-start; gap: 0.75rem; }
        .info-icon { width: 1.15rem; height: 1.15rem; color: var(--primary-light); margin-top: 0.15rem; }
        .info-label { display: block; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.05em; margin-bottom: 1px; }
        .info-value { font-size: 0.875rem; font-weight: 700; color: var(--text-dark); display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .card-actions { margin-top: auto; display: flex; gap: 0.75rem; }
        .btn { padding: 0.9rem 1.5rem; border-radius: 1rem; font-size: 0.95rem; font-weight: 700; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; border: none; }
        .btn-main { background: var(--primary); color: white; flex: 2; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25); }
        .btn-main:hover { background: #4338ca; transform: translateY(-2px); box-shadow: 0 8px 16px rgba(79, 70, 229, 0.35); }
        .btn-secondary { background: #f1f5f9; color: var(--text-dark); flex: 1; border: 1px solid var(--border); }
        .btn-secondary:hover { background: #e2e8f0; }

        .toast-notif { position: fixed; bottom: 2rem; left: 50%; transform: translateX(-50%) translateY(200%); background: var(--text-dark); color: white; padding: 1rem 2rem; border-radius: 3rem; font-weight: 700; font-size: 0.95rem; display: flex; align-items: center; gap: 0.75rem; transition: transform 0.4s cubic-bezier(0.18, 0.89, 0.32, 1.28); z-index: 9999; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .toast-notif.active { transform: translateX(-50%) translateY(0); }

        @media (max-width: 850px) {
            .controls-wrapper { flex-direction: column; align-items: stretch; }
            .search-container { max-width: none; }
            .events-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="app-shell">
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('events.index') }}" class="brand">
                <h1>shrivra</h1>
                <span class="brand-emoji">⚡</span>
            </a>
            
            <div class="user-nav">
                <div class="profile-trigger" id="profileTrigger">
                    <div class="avatar">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>

                <div class="dropdown-menu" id="profileDropdown">
                    <div class="dropdown-header">
                        <p>Manager Account</p>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                    <ul class="dropdown-list">
                        <li><a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="dropdown-item">Dashboard</a></li>
                        <li><a href="{{ route('profile') }}" class="dropdown-item">My Profile</a></li>
                        <li><a href="{{ route('settings') }}" class="dropdown-item">Settings</a></li>
                        @if(auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.event.add') }}" class="dropdown-item">Create Event</a></li>
                        @endif
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item logout" style="width: 100%; border: none; background: none; cursor: pointer; text-align: left;">
                                    Sign out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-container">
        <nav class="back-nav">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="btn-back">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Hub</span>
            </a>
        </nav>
        
        <header class="page-intro">
            <h2>Find your next experience</h2>
            <p>Premium events curated specifically for your professional growth.</p>
        </header>

        <section class="controls-wrapper">
            <div class="search-container">
                <svg class="search-icon-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" placeholder="Search by title, host, or location..." id="eventFilterInput">
            </div>

            <div class="filter-tabs" id="filterTabs">
                <button class="filter-tab active" data-filter="all">All Events</button>
                <button class="filter-tab" data-filter="featured">Featured</button>
                <button class="filter-tab" data-filter="virtual">Virtual</button>
                <button class="filter-tab" data-filter="month">This Month</button>
            </div>
        </section>

        <div class="events-grid" id="eventsContainer">
            @forelse($events as $event)
            <!-- Added data attributes for JS filtering -->
            <article class="event-card" 
                     data-title="{{ strtolower($event->title) }}" 
                     data-manager="{{ strtolower($event->manager->name) }}"
                     data-location="{{ strtolower($event->location ?? 'online') }}"
                     data-virtual="{{ $event->is_virtual ? 'true' : 'false' }}"
                     data-featured="{{ $event->is_featured ? 'true' : 'false' }}"
                     data-date="{{ $event->date }}">
                
                <div class="card-header-visual">
                    @if($event->date)
                    <div class="date-float">
                        <span class="day">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</span>
                        <span class="month">{{ \Carbon\Carbon::parse($event->date)->format('M') }}</span>
                    </div>
                    @endif
                </div>

                <div class="card-inner">
                    <div class="badge-row">
                        @if($event->is_featured)
                        <span class="badge badge-featured">★ Featured</span>
                        @endif
                        @if($event->category)
                        <span class="badge badge-category">{{ $event->category }}</span>
                        @endif
                        <span class="badge badge-type">{{ $event->is_virtual ? 'Virtual' : 'In-Person' }}</span>
                    </div>

                    <h3 class="card-title">{{ $event->title }}</h3>
                    <p class="card-excerpt">{{ Str::limit($event->description, 115) }}</p>

                    <ul class="info-grid">
                        <li class="info-item">
                            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            <div><span class="info-label">Host</span><span class="info-value">{{ $event->manager->name }}</span></div>
                        </li>
                        <li class="info-item">
                            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                            <div><span class="info-label">Location</span><span class="info-value">{{ $event->location ?? 'Online' }}</span></div>
                        </li>
                        <li class="info-item">
                            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <div><span class="info-label">Time</span><span class="info-value">{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</span></div>
                        </li>
                        <li class="info-item">
                            <svg class="info-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            <div><span class="info-label">Capacity</span><span class="info-value">{{ $event->users->count() }} joined</span></div>
                        </li>
                    </ul>

                    <div class="card-actions">
                        <a href="/events/{{ $event->id }}" class="btn btn-main">
                            <span>See Details</span>
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <button class="btn btn-secondary" onclick="shareEventLink('{{ $event->id }}', '{{ addslashes($event->title) }}')">
                            <span>Share</span>
                        </button>
                    </div>
                </div>
            </article>
            @empty
            <div id="noEvents" style="grid-column: 1/-1; text-align: center; padding: 6rem 2rem;">
                <h3 style="font-size: 1.5rem; color: var(--text-dark); font-weight: 800;">No events listed yet</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Be the first to create one!</p>
            </div>
            @endforelse
            
            <!-- Dynamic No Results Message -->
            <div id="noResults" style="grid-column: 1/-1; text-align: center; padding: 6rem 2rem; display: none;">
                <span style="font-size: 3rem;">🔍</span>
                <h3 style="font-size: 1.5rem; color: var(--text-dark); font-weight: 800; margin-top: 1rem;">No matching events</h3>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Try adjusting your filters or search terms.</p>
            </div>
        </div>
    </main>
</div>

<div id="toast" class="toast-notif">
    <span id="toastIcon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></span>
    <span id="toastMsg">Link copied!</span>
</div>

<script>
    // Profile Dropdown
    const profileTrigger = document.getElementById('profileTrigger');
    const profileDropdown = document.getElementById('profileDropdown');

    profileTrigger?.addEventListener('click', (e) => {
        e.stopPropagation();
        profileDropdown.classList.toggle('active');
    });

    document.addEventListener('click', () => profileDropdown?.classList.remove('active'));

    // --- FILTERING SYSTEM ---
    const filterInput = document.getElementById('eventFilterInput');
    const filterTabs = document.querySelectorAll('.filter-tab');
    const eventCards = document.querySelectorAll('.event-card');
    const noResults = document.getElementById('noResults');

    let currentTab = 'all';

    function applyFilters() {
        const query = filterInput.value.toLowerCase();
        const now = new Date();
        const currentMonth = now.getMonth();
        const currentYear = now.getFullYear();
        let visibleCount = 0;

        eventCards.forEach(card => {
            const title = card.dataset.title;
            const manager = card.dataset.manager;
            const location = card.dataset.location;
            const isVirtual = card.dataset.virtual === 'true';
            const isFeatured = card.dataset.featured === 'true';
            const eventDateStr = card.dataset.date;
            
            // Text Search Check
            const matchesSearch = title.includes(query) || manager.includes(query) || location.includes(query);
            
            // Tab Category Check
            let matchesTab = false;
            if (currentTab === 'all') {
                matchesTab = true;
            } else if (currentTab === 'featured') {
                matchesTab = isFeatured;
            } else if (currentTab === 'virtual') {
                matchesTab = isVirtual;
            } else if (currentTab === 'month') {
                if (eventDateStr) {
                    const eventDate = new Date(eventDateStr);
                    matchesTab = (eventDate.getMonth() === currentMonth && eventDate.getFullYear() === currentYear);
                }
            }

            if (matchesSearch && matchesTab) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show "No Results" if applicable
        if (noResults) {
            noResults.style.display = (visibleCount === 0 && eventCards.length > 0) ? 'block' : 'none';
        }
    }

    // Input Event Listener
    filterInput?.addEventListener('input', applyFilters);

    // Tab Event Listeners
    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentTab = tab.dataset.filter;
            applyFilters();
        });
    });

    // Share Logic
    function shareEventLink(id, title) {
        const link = `${window.location.origin}/events/${id}`;
        const textArea = document.createElement("textarea");
        textArea.value = link;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);

        const toast = document.getElementById('toast');
        document.getElementById('toastMsg').innerText = `Link for "${title}" copied!`;
        toast.classList.add('active');
        setTimeout(() => toast.classList.remove('active'), 3000);
    }
</script>

</body>
</html>