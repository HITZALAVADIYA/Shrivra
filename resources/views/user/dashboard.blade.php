<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ __('User Dashboard') }} - shrivra ⚡</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --primary-soft: #eef2ff;
            --accent: #10b981;
            --accent-soft: #ecfdf5;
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

        .app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- NAVBAR --- */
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

        .brand h1 {
            font-size: 1.25rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.03em;
            cursor: pointer;
        }

        .user-nav {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.4rem;
            padding-right: 0.75rem;
            border-radius: 2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #f1f5f9;
        }

        .profile-trigger:hover {
            background: #e2e8f0;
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

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            width: 220px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 1rem;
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

        .dropdown-header span {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text-dark);
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text-main);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.2s;
        }

        .dropdown-item:hover { background: var(--primary-soft); color: var(--primary); }

        /* --- CONTENT --- */
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
            width: 100%;
        }

        .welcome-hero {
            background: linear-gradient(135deg, var(--text-dark) 0%, #1e293b 100%);
            border-radius: 1.5rem;
            padding: 3rem;
            color: white;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        .welcome-hero::after {
            content: "";
            position: absolute;
            top: 0; right: 0; width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.15) 0%, transparent 70%);
            z-index: 1;
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            margin-bottom: 0.75rem;
            position: relative;
            z-index: 2;
        }

        .welcome-desc {
            font-size: 1.1rem;
            opacity: 0.8;
            max-width: 600px;
            margin-bottom: 2rem;
            position: relative;
            z-index: 2;
        }

        /* --- STATS --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 1.25rem;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: transform 0.3s;
        }

        .stat-card:hover { transform: translateY(-5px); }

        .stat-icon {
            width: 56px; height: 56px;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* --- EVENTS TABLE --- */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .events-card {
            background: white;
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        .event-item {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.2s;
            cursor: pointer;
        }

        .event-item:last-child { border-bottom: none; }
        .event-item:hover { background: #f8fafc; }

        .event-info { display: flex; align-items: center; gap: 1.25rem; }

        .event-date-mini {
            width: 50px;
            text-align: center;
            border-right: 2px solid var(--primary-soft);
            padding-right: 1.25rem;
        }

        .event-date-mini .day { display: block; font-weight: 800; color: var(--text-dark); font-size: 1.1rem; }
        .event-date-mini .month { display: block; font-size: 0.7rem; font-weight: 700; color: var(--primary); text-transform: uppercase; }

        .event-main-title { font-weight: 700; color: var(--text-dark); font-size: 1rem; margin-bottom: 0.15rem; }
        .event-host { font-size: 0.85rem; color: var(--text-muted); }

        .status-pill {
            padding: 0.35rem 0.85rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 700;
            background: var(--accent-soft);
            color: var(--accent);
        }

        /* --- BUTTONS --- */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
        }

        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #4338ca; transform: translateY(-2px); }

        .btn-ghost { background: var(--primary-soft); color: var(--primary); }
        .btn-ghost:hover { background: #e0e7ff; }

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .welcome-hero { padding: 2rem; }
            .event-item { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .event-date-mini { border-right: none; padding-right: 0; text-align: left; border-bottom: 2px solid var(--primary-soft); width: 100%; padding-bottom: 0.5rem; margin-bottom: 0.5rem; }
        }
    </style>
</head>

<body>
<div class="app-shell">
    <nav class="navbar">
        <div class="navbar-inner">
            <div class="brand" onclick="window.location.href='{{ route('events.index') }}'">
                <h1>shrivra ⚡</h1>
            </div>
            
            <div class="user-nav">
                <div class="profile-trigger" id="profileTrigger">
                    <div class="avatar">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <span class="user-name" style="font-size: 0.875rem; font-weight: 600;">{{ auth()->user()->name }}</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>

                <div class="dropdown-menu" id="profileDropdown">
                    <div class="dropdown-header">
                        <p style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; font-weight: 800; margin-bottom: 0.25rem;">Account</p>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                    <a href="{{ route('profile') }}" class="dropdown-item">Profile Settings</a>
                    <a href="{{ route('events.index') }}" class="dropdown-item">Browse Events</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item" style="width: 100%; border: none; background: none; text-align: left; cursor: pointer; color: #ef4444;">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-container">
        <!-- Welcome Hero -->
        <div class="welcome-hero">
            <h2 class="welcome-title">Welcome back, {{ auth()->user()->name }}! 👋</h2>
            <p class="welcome-desc">You're currently participating in {{ $joinedEvents->count() }} events. Stay updated with your schedule and explore new opportunities.</p>
            <a href="{{ route('events.index') }}" class="btn btn-primary">
                Explore New Events
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div>
                    <div class="stat-value counter" data-target="{{ $joinedEvents->count() }}">0</div>
                    <div class="stat-label">Total Joined</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🔥</div>
                <div>
                    <div class="stat-value counter" data-target="{{ $upcomingEvents ?? 0 }}">0</div>
                    <div class="stat-label">Upcoming</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div>
                    <div class="stat-value counter" data-target="{{ $pastEvents ?? 0 }}">0</div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
        </div>

        <!-- Events List -->
        <div class="section-header">
            <h3 class="section-title">Your Active Events</h3>
            @if($joinedEvents->count() > 0)
                <span style="font-size: 0.85rem; font-weight: 700; color: var(--primary);">{{ $joinedEvents->count() }} EVENTS</span>
            @endif
        </div>

        <div class="events-card">
            @forelse($joinedEvents as $event)
                <div class="event-item" onclick="window.location.href='{{ route('events.show', $event->id) }}'">
                    <div class="event-info">
                        <div class="event-date-mini">
                            <span class="day">{{ $event->event_date ? $event->event_date->format('d') : '--' }}</span>
                            <span class="month">{{ $event->event_date ? $event->event_date->format('M') : 'TBD' }}</span>
                        </div>
                        <div>
                            <h4 class="event-main-title">{{ $event->title }}</h4>
                            <p class="event-host">Host: {{ $event->manager->name ?? 'System' }} • {{ $event->location ?? 'Online' }}</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1.5rem;">
                        <span class="status-pill">Attending</span>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-ghost" style="padding: 0.5rem 1rem; font-size: 0.8rem;">Details</a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🗓️</div>
                    <h3 style="color: var(--text-dark); font-weight: 700; margin-bottom: 0.5rem;">No events joined yet</h3>
                    <p style="margin-bottom: 2rem;">It looks like you haven't signed up for any events. Start your journey by exploring the gallery.</p>
                    <a href="{{ route('events.index') }}" class="btn btn-primary">Find Events</a>
                </div>
            @endforelse
        </div>
    </main>
</div>

<script>
    // Profile Dropdown
    const profileTrigger = document.getElementById('profileTrigger');
    const profileDropdown = document.getElementById('profileDropdown');

    profileTrigger.addEventListener('click', (e) => {
        e.stopPropagation();
        profileDropdown.classList.toggle('active');
    });

    document.addEventListener('click', (e) => {
        if (!profileDropdown.contains(e.target)) {
            profileDropdown.classList.remove('active');
        }
    });

    // Animated Counters
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const increment = target / 50;
        
        const updateCount = () => {
            const count = +counter.innerText;
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });
</script>
</body>
</html>