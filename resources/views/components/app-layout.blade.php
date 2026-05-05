<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars(config('app.name', 'Laravel')); ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/app.js" defer></script>

    <style>
        :root {
            --primary-color: #312e81; /* Indigo 900 */
            --secondary-color: #f0f9ff; /* Sky 50 */
            --accent-color: #06b6d4; /* Cyan 500 */
            --accent-dark: #0891b2; /* Cyan 600 */
        }

        .bg-primary { background-color: var(--primary-color); }
        .text-primary { color: var(--primary-color); }
        .bg-secondary { background-color: var(--secondary-color); }
        .text-secondary { color: var(--secondary-color); }
        .bg-accent { background-color: var(--accent-color); }
        .text-accent { color: var(--accent-color); }
        .bg-accent-dark { background-color: var(--accent-dark); }
        .text-accent-dark { color: var(--accent-dark); }
    </style>
</head>
<body class="antialiased bg-secondary">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="bg-primary shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="/" class="text-white font-bold text-xl">
                                Event Management
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <?php if(auth()->check()): ?>
                                <?php if(auth()->user()->role === 'admin'): ?>
                                    <a href="<?php echo htmlspecialchars(route('admin.dashboard')); ?>" class="text-white hover:text-accent px-3 py-2 rounded-md text-sm font-medium <?php echo request()->routeIs('admin.dashboard') ? 'bg-accent-dark' : ''; ?>">
                                        Dashboard
                                    </a>
                                    <a href="<?php echo htmlspecialchars(route('admin.event.add')); ?>" class="text-white hover:text-accent px-3 py-2 rounded-md text-sm font-medium <?php echo request()->routeIs('admin.event.add') ? 'bg-accent-dark' : ''; ?>">
                                        Add Event
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo htmlspecialchars(route('user.dashboard')); ?>" class="text-white hover:text-accent px-3 py-2 rounded-md text-sm font-medium <?php echo request()->routeIs('user.dashboard') ? 'bg-accent-dark' : ''; ?>">
                                        Dashboard
                                    </a>
                                    <a href="<?php echo htmlspecialchars(route('events.index')); ?>" class="text-white hover:text-accent px-3 py-2 rounded-md text-sm font-medium <?php echo request()->routeIs('events.index') ? 'bg-accent-dark' : ''; ?>">
                                        Browse Events
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <?php if(auth()->check()): ?>
                            <div class="ml-3 relative">
                                <button id="profile-button" class="text-white hover:text-accent px-3 py-2 rounded-md text-sm font-medium flex items-center">
                                    <?php echo htmlspecialchars(auth()->user()->name); ?> (<?php echo htmlspecialchars(auth()->user()->role); ?>)
                                    <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                                    <a href="<?php echo htmlspecialchars(route('profile')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                    <a href="<?php echo htmlspecialchars(route('settings')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                                    <form method="POST" action="<?php echo htmlspecialchars(route('logout')); ?>">
                                        <input type="hidden" name="_token" value="<?php echo htmlspecialchars(csrf_token()); ?>">
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                                    </form>
                                </div>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo htmlspecialchars(route('login')); ?>" class="text-white hover:text-accent px-3 py-2 rounded-md text-sm font-medium">
                                Login
                            </a>
                            <a href="<?php echo htmlspecialchars(route('register')); ?>" class="text-white hover:text-accent px-3 py-2 rounded-md text-sm font-medium ml-4">
                                Register
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <?php if (isset($header)): ?>
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <?php echo $header; ?>
                </div>
            </header>
        <?php endif; ?>

        <!-- Main Content -->
        <main class="flex-1">
            <?php echo $slot; ?>
        </main>

        <!-- Footer -->
        <footer class="bg-primary text-white py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p>&copy; 2026 Event Management System. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>
