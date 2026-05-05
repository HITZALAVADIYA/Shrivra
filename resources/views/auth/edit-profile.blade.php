<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ __('Edit Profile') }} - shrivra ⚡</title>
    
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

        /* --- SUCCESS MESSAGE --- */
        .success-banner {
            background: var(--accent-soft);
            color: var(--accent);
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            border: 1px solid rgba(16, 185, 129, 0.2);
            animation: slideDown 0.4s cubic-bezier(0.18, 0.89, 0.32, 1.28);
        }

        @keyframes slideDown {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .edit-card {
            background: white;
            border-radius: 2rem;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-card);
        }

        .edit-header-visual {
            height: 120px;
            background: linear-gradient(135deg, var(--text-dark) 0%, #1e293b 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .edit-avatar-large {
            width: 80px;
            height: 80px;
            background: var(--primary);
            color: white;
            border: 4px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            position: relative;
            z-index: 10;
            margin-bottom: -80px;
        }

        .edit-content {
            padding: 4rem 2.5rem 2.5rem;
        }

        .edit-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
            text-align: center;
        }

        .edit-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 3rem;
            text-align: center;
        }

        /* --- FORM STYLES --- */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 1px solid var(--border);
            border-radius: 1rem;
            font-size: 1rem;
            background: white;
            transition: all 0.2s ease;
            color: var(--text-dark);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* Read Only Specific Styles */
        .form-input.readonly {
            background: #f1f5f9;
            color: var(--text-muted);
            cursor: not-allowed;
            border-color: var(--border);
            padding-right: 3rem;
        }

        .lock-icon {
            position: absolute;
            right: 1.25rem;
            color: var(--text-muted);
            pointer-events: none;
        }

        .form-error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        /* --- ACTIONS --- */
        .form-actions {
            margin-top: 3rem;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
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
            gap: 0.6rem;
            border: none;
        }

        .btn-primary { 
            background: var(--primary); 
            color: white; 
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); 
        }

        .btn-primary:hover { 
            background: #4338ca; 
            transform: translateY(-2px); 
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.3);
        }

        .btn-outline { 
            background: white; 
            color: var(--text-dark); 
            border: 1px solid var(--border); 
        }

        .btn-outline:hover { 
            background: #f1f5f9; 
            border-color: var(--text-muted);
        }

        @media (max-width: 640px) {
            .form-actions { grid-template-columns: 1fr; }
            .edit-content { padding: 4rem 1.5rem 1.5rem; }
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
                    <a href="{{ route('profile') }}" class="dropdown-item">View Profile</a>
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
            <a href="{{ route('profile') }}" class="btn-back-link">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Profile
            </a>
        </div>

        @if(session('success') || session('status') === 'profile-updated')
            <div class="success-banner">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') ?? 'Profile details updated successfully!' }}</span>
            </div>
        @endif

        <div class="edit-card">
            <div class="edit-header-visual">
                <div class="edit-avatar-large">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>

            <div class="edit-content">
                <h2 class="edit-title">Edit Account</h2>
                <p class="edit-subtitle">Maintain your personal details and identity</p>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <div class="input-wrapper">
                            <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-input" required autofocus>
                        </div>
                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" value="{{ auth()->user()->email }}" class="form-input readonly" readonly tabindex="-1">
                            <svg class="lock-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">Email address is linked to your identity and cannot be changed.</p>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('profile') }}" class="btn btn-outline">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Update Profile
                        </button>
                    </div>
                </form>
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