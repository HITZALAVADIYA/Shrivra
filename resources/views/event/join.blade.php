<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Event - Event Management</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <nav class="bg-primary-dark text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Event Management</h1>
            <div>
                <span class="mr-4">Welcome, {{ Auth::user()->name }}</span>
                <a href="{{ route('user.dashboard') }}" class="bg-secondary-light text-primary-dark px-4 py-2 rounded mr-2">Dashboard</a>
                <a href="{{ route('events.index') }}" class="bg-accent-blue hover:bg-accent-dark-blue text-white px-4 py-2 rounded mr-2">All Events</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-accent-blue hover:bg-accent-dark-blue text-white px-4 py-2 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container mx-auto p-8">
        <h2 class="text-2xl font-bold mb-6 text-primary-dark">Join an Event</h2>
        <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-700 mb-4">Enter the unique event code to join an event:</p>
            <form method="POST" action="{{ route('event.join.post') }}">
                @csrf

                <div class="mb-4">
                    <label for="unique_code" class="block text-sm font-medium text-gray-700">Event Code</label>
                    <input type="text" name="unique_code" id="unique_code" value="{{ old('unique_code') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 uppercase" placeholder="Enter 8-character code" maxlength="8" required>
                    @error('unique_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" class="bg-accent-blue hover:bg-accent-dark-blue text-white font-bold py-2 px-4 rounded">
                        Join Event
                    </button>
                    <a href="{{ route('events.index') }}" class="text-gray-600 hover:text-gray-900">Browse Events</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
