<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ __('My Profile') }} - shrivra ⚡</title>
    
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
            width: 100%;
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

        /* --- PROFILE DROPDOWN --- */
        .user-nav {
            position: relative;
            display: flex;
            align-items: center;
            gap: 1rem;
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
            border: 1px solid transparent;
            background: #f1f5f9;
        }

        .profile-trigger:hover {
            background: #e2e8f0;
            border-color: var(--border);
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

        /* --- MAIN CONTENT --- */
        .main-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            width: 100%;
        }

        .back-nav {
            margin-bottom: 1.5rem;
        }

        .btn-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            transition: all 0.2s;
        }

        .btn-back-link:hover {
            background: white;
            color: var(--primary);
            border-color: var(--primary-light);
        }

        .profile-card {
            background: white;
            border-radius: 2rem;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-card);
        }

        .profile-header-visual {
            height: 160px;
            background: linear-gradient(135deg, var(--text-dark) 0%, #1e293b 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-avatar-large {
            width: 100px;
            height: 100px;
            background: var(--primary);
            color: white;
            border: 4px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            position: relative;
            z-index: 10;
            margin-bottom: -100px;
        }

        .profile-content {
            padding: 4rem 2.5rem 2.5rem;
            text-align: center;
        }

        .profile-name {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
        }

        .profile-email {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        /* --- INFO SECTIONS --- */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-top: 2rem;
            text-align: left;
        }

        .info-group {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 1.25rem;
            border: 1px solid var(--border);
        }

        .info-title {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border);
        }

        .detail-row:last-child { border-bottom: none; }

        .detail-label {
            font-weight: 600;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.95rem;
        }

        .detail-value {
            font-weight: 700;
            color: var(--primary);
            font-size: 0.95rem;
        }

        .role-badge {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            text-transform: capitalize;
            font-size: 0.8rem;
        }

        /* --- ACTIONS --- */
        .profile-actions {
            margin-top: 3rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn {
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            font-size: 0.95rem;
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

        .btn-primary { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); }
        .btn-primary:hover { background: #4338ca; transform: translateY(-2px); }

        .btn-outline { background: white; color: var(--text-dark); border: 1px solid var(--border); }
        .btn-outline:hover { background: #f1f5f9; }

        @media (max-width: 640px) {
            .profile-actions { grid-template-columns: 1fr; }
            .profile-content { padding: 4rem 1.5rem 1.5rem; }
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
                    <span style="font-size: 0.875rem; font-weight: 600;">{{ auth()->user()->name }}</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>

                <div class="dropdown-menu" id="profileDropdown">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="dropdown-item">Dashboard</a>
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
        <div class="back-nav">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="btn-back-link">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Workspace
            </a>
        </div>

        <div class="profile-card">
            <div class="profile-header-visual">
                <div class="profile-avatar-large">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>

            <div class="profile-content">
                <h2 class="profile-name">{{ auth()->user()->name }}</h2>
                <p class="profile-email">{{ auth()->user()->email }}</p>

                @if(session('success'))
                <div style="background: var(--accent); color: white; padding: 1rem; border-radius: 0.75rem; margin-bottom: 2rem; text-align: center; font-weight: 600;">
                    {{ session('success') }}
                </div>
                @endif

                <div class="info-grid">
                    <div class="info-group">
                        <span class="info-title">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Account Details
                        </span>
                        
                        <div class="detail-row">
                            <span class="detail-label">Full Name</span>
                            <span class="detail-value" style="color: var(--text-dark)">{{ Auth::user()->name }}</span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">Email Address</span>
                            <span class="detail-value" style="color: var(--text-dark)">{{ Auth::user()->email }}</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Account Role</span>
                            <span class="role-badge">{{ Auth::user()->role }}</span>
                        </div>
                    </div>

                    <div class="info-group">
                        <span class="info-title">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Account Activity
                        </span>
                        
                        <div class="detail-row">
                            <span class="detail-label">Member Since</span>
                            <span class="detail-value">{{ Auth::user()->created_at->format('F Y') }}</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-label">Status</span>
                            <span class="detail-value" style="color: var(--accent)">Active Verified</span>
                        </div>
                    </div>
                </div>

                <div class="profile-actions">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="btn btn-outline">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Dashboard
                    </a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Profile
                    </a>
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
</script>
</body>
</html>