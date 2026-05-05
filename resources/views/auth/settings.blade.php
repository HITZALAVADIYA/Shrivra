<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ __('Settings') }} - shrivra ⚡</title>
    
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
            --danger: #ef4444;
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

        .profile-trigger:hover { background: #e2e8f0; }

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

        .dropdown-menu.active { opacity: 1; visibility: visible; transform: translateY(0); }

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
            max-width: 900px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            width: 100%;
        }

        .back-nav { margin-bottom: 2rem; }

        .btn-back-styled {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            background: white;
            border: 1px solid var(--border);
            border-radius: 0.85rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-card);
        }

        .btn-back-styled:hover {
            color: var(--primary);
            border-color: var(--primary-light);
            transform: translateX(-4px);
            box-shadow: var(--shadow-hover);
        }

        .page-header { margin-bottom: 2.5rem; }
        .page-header h2 { font-size: 2.25rem; font-weight: 800; color: var(--text-dark); letter-spacing: -0.03em; }
        .page-header p { color: var(--text-muted); font-size: 1.1rem; }

        /* --- SETTINGS CARDS --- */
        .settings-stack { display: flex; flex-direction: column; gap: 1.5rem; }

        .settings-card {
            background: white;
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        .card-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 1rem;
            background: #fcfdfe;
        }

        .card-icon {
            width: 40px; height: 40px;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 0.75rem;
            display: flex; align-items: center; justify-content: center;
        }

        .card-title-group h3 { font-size: 1.1rem; font-weight: 700; color: var(--text-dark); }
        .card-title-group p { font-size: 0.85rem; color: var(--text-muted); }

        .card-body { padding: 2rem; }

        /* --- UI ELEMENTS --- */
        .settings-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .settings-row:last-child { border-bottom: none; padding-bottom: 0; }
        .settings-row:first-child { padding-top: 0; }

        .row-info h4 { font-size: 0.95rem; font-weight: 600; color: var(--text-dark); }
        .row-info p { font-size: 0.85rem; color: var(--text-muted); }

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

        .btn-sm { padding: 0.5rem 1rem; font-size: 0.8rem; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #4338ca; }
        .btn-outline { background: white; color: var(--text-dark); border: 1px solid var(--border); }
        .btn-outline:hover { background: #f8fafc; border-color: var(--text-muted); }
        .btn-danger { background: #fef2f2; color: var(--danger); }
        .btn-danger:hover { background: #fee2e2; }

        @media (max-width: 640px) {
            .settings-row { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .main-container { padding: 2rem 1rem; }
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
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>

                <div class="dropdown-menu" id="profileDropdown">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="dropdown-item">Dashboard</a>
                    <a href="{{ route('profile') }}" class="dropdown-item">My Profile</a>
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
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="btn-back-styled">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Dashboard
            </a>
        </div>

        <header class="page-header">
            <h2>Account Settings</h2>
            <p>Manage your account preferences and security configuration.</p>
        </header>

        <div class="settings-stack">
            <!-- Security Section -->
            <section class="settings-card">
                <div class="card-header">
                    <div class="card-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div class="card-title-group">
                        <h3>Security & Access</h3>
                        <p>Keep your account safe with a strong password.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="settings-row">
                        <div class="row-info">
                            <h4>Update Password</h4>
                            <p>Ensure your account is using a long, random password to stay secure.</p>
                        </div>
                        <a href="{{ route('password.change') }}" class="btn btn-outline btn-sm">Change Password</a>
                    </div>
                    <div class="settings-row">
                        <div class="row-info">
                            <h4>Two-Factor Authentication</h4>
                            <p>Add an extra layer of security to your account.</p>
                        </div>
                        <span class="btn btn-outline btn-sm" style="opacity: 0.5; cursor: not-allowed;">Setup 2FA</span>
                    </div>
                </div>
            </section>

            <!-- Danger Zone -->
            <section class="settings-card" style="border-color: #fecaca;">
                <div class="card-header" style="background: #fff5f5;">
                    <div class="card-icon" style="background: #fee2e2; color: var(--danger);">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </div>
                    <div class="card-title-group">
                        <h3 style="color: #b91c1c;">Danger Zone</h3>
                        <p>Actions that are permanent and cannot be undone.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="settings-row">
                        <div class="row-info">
                            <h4>Delete Account</h4>
                            <p>Permanently remove your account and all associated data.</p>
                        </div>
                        <button class="btn btn-danger btn-sm">Delete Account</button>
                    </div>
                </div>
            </section>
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