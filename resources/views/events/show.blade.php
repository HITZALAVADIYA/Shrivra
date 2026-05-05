<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $event->title }} - Event Details</title>
    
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
            max-width: 900px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            width: 100%;
        }

        .event-card {
            background: white;
            border-radius: 2rem;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-card);
        }

        .card-hero {
            height: 200px;
            background: linear-gradient(135deg, var(--primary) 0%, #6366f1 100%);
            position: relative;
            padding: 2rem;
            display: flex;
            align-items: flex-end;
        }

        .card-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
        }

        .card-inner {
            padding: 2.5rem;
            background: white;
            margin-top: -40px;
            border-radius: 2.5rem 2.5rem 0 0;
            position: relative;
        }

        .event-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.04em;
            margin-bottom: 1rem;
            line-height: 1.1;
        }

        .event-description {
            font-size: 1.1rem;
            color: var(--text-main);
            margin-bottom: 2.5rem;
            opacity: 0.9;
            white-space: pre-line;
        }

        /* --- MAP --- */
        .map-section {
            margin-bottom: 2.5rem;
            border-radius: 1.5rem;
            overflow: hidden;
            border: 1px solid var(--border);
            background: var(--bg-page);
        }

        #event-map {
            width: 100%;
            height: 350px;
            border: none;
            display: block;
        }

        .map-action {
            padding: 1rem;
            background: white;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: center;
        }

        /* --- INFO GRID --- */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
            padding: 2rem;
            background: #f8fafc;
            border-radius: 1.5rem;
            border: 1px solid var(--border);
        }

        .info-item {
            display: flex;
            gap: 0.75rem;
        }

        .info-icon { font-size: 1.25rem; }
        .info-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 0.15rem;
        }
        .info-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* --- BUTTONS --- */
        .actions-footer {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: 1rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: none;
        }

        .btn-main {
            background: var(--primary);
            color: white;
            flex: 2;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .btn-main:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        .btn-outline {
            background: white;
            color: var(--text-dark);
            border: 1px solid var(--border);
            flex: 1;
        }

        .btn-outline:hover { background: #f1f5f9; }

        .btn-joined {
            background: var(--accent-soft);
            color: var(--accent);
            cursor: default;
            flex: 2;
        }

        @media (max-width: 640px) {
            .actions-footer { flex-direction: column; }
            .btn { width: 100%; }
            .event-title { font-size: 1.75rem; }
            .card-inner { padding: 1.5rem; }
        }

        /* Popup Animation */
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
                        {{ auth()->check() ? substr(auth()->user()->name, 0, 1) : '?' }}
                    </div>
                    <span style="font-size: 0.875rem; font-weight: 600;">{{ auth()->check() ? auth()->user()->name : 'Guest' }}</span>
                </div>

                <div class="dropdown-menu" id="profileDropdown">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="dropdown-item">Dashboard</a>
                    <a href="{{ route('profile') }}" class="dropdown-item">Settings</a>
                    <a href="{{ route('events.index') }}" class="dropdown-item">My Events</a>
                    <a href="{{ route('events.joined') }}" class="dropdown-item">Joined Events</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item" style="width: 100%; border: none; background: none; text-align: left; cursor: pointer; color: #ef4444;">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-container">
        <div class="event-card">
            <div class="card-hero"></div>

            <div class="card-inner">
                <h1 class="event-title">{{ $event->title }}</h1>
                <p class="event-description">{{ $event->description }}</p>

                <div class="map-section">
                    @if($event->latitude && $event->longitude)
                        <iframe id="event-map" src="https://maps.google.com/maps?q={{ $event->latitude }},{{ $event->longitude }}&output=embed"></iframe>
                    @elseif($event->location)
                        <iframe id="event-map" src="https://maps.google.com/maps?q={{ urlencode($event->location) }}&output=embed"></iframe>
                    @endif
                    
                    <div class="map-action">
                        @if($event->latitude && $event->longitude)
                            <a href="https://www.google.com/maps?q={{ $event->latitude }},{{ $event->longitude }}" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.5rem 1rem;">Open in Google Maps</a>
                        @elseif($event->location)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($event->location) }}" target="_blank" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.5rem 1rem;">Open in Google Maps</a>
                        @endif
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-icon">📅</span>
                        <div>
                            <span class="info-label">Date & Time</span>
                            <span class="info-value">
                                @if($event->event_date) {{ $event->event_date->format('d F Y') }} @endif
                                @if($event->event_time) at {{ $event->event_time->format('H:i') }} @endif
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">📍</span>
                        <div>
                            <span class="info-label">Address</span>
                            <span class="info-value">{{ $event->location ?? 'Global / Online' }}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">👤</span>
                        <div>
                            <span class="info-label">Host</span>
                            <span class="info-value">{{ $event->manager->name ?? 'System' }}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">👥</span>
                        <div>
                            <span class="info-label">Attendees</span>
                            <span class="info-value">{{ $event->users->count() }} joined</span>
                        </div>
                    </div>
                </div>

                @if(auth()->check() && auth()->user()->id === $event->manager_id)
                <!-- Manager Event Management Section -->
                <div style="margin-bottom: 3rem; padding: 2rem; background: #f8fafc; border-radius: 1.5rem; border: 1px solid var(--border);">
                    <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--text-dark); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>👥</span> Event Participants
                    </h3>

                    @if($event->users->count() > 0)
                        <div style="display: grid; gap: 1rem;">
                            @foreach($event->users as $user)
                                <div style="display: flex; align-items: center; justify-between; padding: 1rem; background: white; border-radius: 1rem; border: 1px solid var(--border); box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);">
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: var(--text-dark);">{{ $user->name }}</div>
                                            <div style="font-size: 0.85rem; color: var(--text-muted);">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 0.5rem; width: 100%;">
                                        <span class="text-slate-500" style="font-size: 1.3rem;" title="Participant">👤</span>
                                        <div style="margin-left: auto; display: flex; align-items: center; gap: 0.5rem;">
                                            <form action="{{ route('admin.event.remove-user', ['event' => $event, 'user' => $user]) }}" method="POST" onsubmit="return confirm('Remove {{ addslashes($user->name) }} from this event?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-50 text-red-500 hover:bg-red-100 hover:text-red-700 border border-red-100 transition" title="Remove user" aria-label="Remove {{ $user->name }}">
                                                    <span style="font-size: 0.9rem; line-height: 1;">🗑️</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                            <div style="font-size: 3rem; margin-bottom: 1rem;">👥</div>
                            <p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem;">No users have joined this event yet.</p>
                            <p style="font-size: 0.9rem;">Share the event code <strong>{{ $event->unique_code }}</strong> to get participants!</p>
                        </div>
                    @endif
                </div>
                @endif

                <div class="actions-footer">
                    <a href="{{ route('events.index') }}" class="btn btn-outline">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Gallery
                    </a>

                    @if(auth()->check() && auth()->user()->role !== 'admin' && !$event->users->contains(auth()->id()))
                        <form id="joinEventForm" action="{{ route('event.join.post') }}" method="POST" style="flex: 2;">
                            @csrf
                            <input type="hidden" name="unique_code" value="{{ $event->unique_code }}">
                            <button id="joinEventButton" type="submit" class="btn btn-main" style="width: 100%;">Confirm & Join Event</button>
                        </form>
                    @elseif(auth()->check() && auth()->user()->role !== 'admin' && $event->users->contains(auth()->id()))
                        <span class="btn btn-joined">✨ You are attending this event</span>
                    @else
                        <!-- Managers see nothing here -->
                    @endif
                </div>
                <div id="joinPopup" class="hidden fixed bottom-5 right-5 max-w-xs bg-green-50 border border-green-200 shadow-lg rounded-xl p-4 text-sm text-green-800 z-50 animate-fade-in">
                    <div class="flex items-center gap-2">
                        <!-- <span class="text-green-600 text-lg">✅</span> -->
                        <strong id="joinPopupText" class="font-semibold"></strong>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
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

    // AJAX for joining event
    const joinEventForm = document.getElementById('joinEventForm');
    const joinEventButton = document.getElementById('joinEventButton');
    const joinPopup = document.getElementById('joinPopup');
    const joinPopupText = document.getElementById('joinPopupText');

    if (joinEventForm && joinEventButton) {
        joinEventForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            const formData = new FormData(this);
            const url = this.action;

            // Disable button
            joinEventButton.disabled = true;
            joinEventButton.textContent = 'Joining...';

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success: show popup and change button
                    joinPopupText.textContent = data.message;
                    joinPopup.classList.remove('hidden');
                    setTimeout(() => {
                        joinPopup.classList.add('hidden');
                    }, 3000);

                    joinEventButton.textContent = 'Joined';
                    joinEventButton.disabled = true;
                    joinEventButton.classList.add('btn-joined');
                } else {
                    // Error: show popup
                    joinPopupText.textContent = data.message;
                    joinPopup.classList.remove('hidden');
                    setTimeout(() => {
                        joinPopup.classList.add('hidden');
                    }, 3000);

                    // Re-enable button
                    joinEventButton.disabled = false;
                    joinEventButton.textContent = 'Confirm & Join Event';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Re-enable button on error
                joinEventButton.disabled = false;
                joinEventButton.textContent = 'Confirm & Join Event';
            });
        });
    }
</script>
</body>
</html>