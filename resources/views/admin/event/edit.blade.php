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
            --shadow-premium: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        body { font-family: 'Inter', sans-serif; letter-spacing: -0.01em; }

        .glass-header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .form-card {
            background: white;
            border-radius: 2.5rem;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-premium);
            overflow: hidden;
        }

        .form-input-premium {
            width: 100%;
            padding: 1rem 1.25rem;
            background: #f8fafc;
            border: 1.5px solid var(--border);
            border-radius: 1.25rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-dark);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-input-premium:focus {
            outline: none;
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .form-label-premium {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 0.75rem;
            margin-left: 0.5rem;
        }

        #map {
            width: 100%;
            height: 350px;
            border-radius: 1.5rem;
            border: 1px solid var(--border);
            margin-bottom: 1.5rem;
            z-index: 10;
        }

        #suggestions {
            position: absolute;
            background: white;
            border: 1px solid var(--border);
            border-radius: 1rem;
            box-shadow: var(--shadow-premium);
            max-height: 250px;
            overflow-y: auto;
            z-index: 1000;
            width: 100%;
            margin-top: 0.5rem;
        }

        #suggestions div {
            padding: 0.75rem 1.25rem;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-dark);
            border-bottom: 1px solid #f1f5f9;
        }

        #suggestions div:hover { background: var(--primary-soft); color: var(--primary); }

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
        }

        .btn-back-styled:hover {
            color: var(--primary);
            border-color: var(--primary-light);
            transform: translateX(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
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

        /* Carbon pattern overlay for visual interest */
        .hero-pattern { background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png'); }
    </style>

    <!-- Sidebar Navigation -->
    <aside
        class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transform transition-transform duration-300 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between h-20 px-8 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-700 flex items-center justify-center text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h1 class="font-black text-slate-900 leading-none text-lg">shrivra⚡</h1>
                        <span class="text-[10px] uppercase tracking-widest font-bold text-slate-400">Workspace 💼</span>
                    </div>
                </div>
            </div>
            <nav class="flex-1 px-4 py-8 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-500 hover:bg-slate-50 transition-all">
                    Dashboard
                </a>
                <a href="{{ route('admin.event.add') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-500 hover:bg-slate-50 transition-all">
                    Create Event
                </a>
                <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-500 hover:bg-slate-50 transition-all">
                    Participants
                </a>
            </nav>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 lg:ml-72 flex flex-col transition-all duration-300">

        <header class="h-20 glass-header flex items-center justify-between px-6 lg:px-10 sticky top-0 z-40 w-full">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Edit Event</h2>
            </div>

            <div class="relative">
                <button @click="profileDropdown = !profileDropdown" class="flex items-center gap-3 p-1 rounded-full hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-200">
                    <div class="w-9 h-9 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-sm border-2 border-white shadow-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </button>
                <div class="absolute right-0 mt-3 w-56 bg-white border border-slate-200 rounded-2xl shadow-xl dropdown-animate p-2" :class="profileDropdown ? 'active' : ''" @click.away="profileDropdown = false">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl">Admin Dashboard</a>
                    <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl">My Profile</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-red-500 hover:bg-red-50 rounded-xl text-left">Logout</button></form>
                </div>
            </div>
        </header>

        <main class="p-6 lg:p-12 max-w-5xl w-full mx-auto space-y-8">

            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="btn-back-styled">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Dashboard
                </a>
            </div>

            <div class="space-y-2">
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">Edit Event ✏️</h1>
                <p class="text-slate-500 font-medium">Update your event details and save changes.</p>
            </div>

            <form method="POST" action="{{ route('admin.event.update', $event) }}" id="eventForm" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="form-card">
                    <div class="h-24 bg-slate-900 relative overflow-hidden flex items-center px-10">
                        <div class="absolute inset-0 opacity-10 hero-pattern"></div>
                        <div class="relative z-10 flex items-center gap-4">
                            <div class="p-3 bg-indigo-500/20 rounded-xl border border-indigo-500/30 text-indigo-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </div>
                            <h3 class="text-white font-bold text-xl">Event Specifications</h3>
                        </div>
                    </div>

                    <div class="p-8 lg:p-12 space-y-8">

                        <!-- Title Field -->
                        <div class="form-group">
                            <label class="form-label-premium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                Event Title
                            </label>
                            <input type="text" name="title" class="form-input-premium @error('title') border-red-400 @enderror" value="{{ old('title', $event->title) }}" required placeholder="e.g. Annual Tech Summit 2024">
                            @error('title') <p class="text-xs text-red-500 mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Category -->
                            <div class="form-group">
                                <label class="form-label-premium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 11h.01M7 15h.01M13 7h.01M13 11h.01M13 15h.01M17 7h.01M17 11h.01M17 15h.01M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    Category
                                </label>
                                <select name="category" class="form-input-premium appearance-none">
                                    <option value="workshop" {{ old('category', $event->category) == 'workshop' ? 'selected' : '' }}>🛠️ Workshop</option>
                                    <option value="meeting" {{ old('category', $event->category) == 'meeting' ? 'selected' : '' }}>🤝 Meeting</option>
                                    <option value="social" {{ old('category', $event->category) == 'social' ? 'selected' : '' }}>🎉 Social</option>
                                </select>
                            </div>
                            <!-- Date -->
                            <div class="form-group">
                                <label class="form-label-premium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Event Date
                                </label>
                                <input type="date" name="event_date" value="{{ old('event_date', $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('Y-m-d') : '') }}" class="form-input-premium">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- 12-Hour Time Picker Component -->
                            <div class="form-group">
                                <label class="form-label-premium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Starting Time (12h)
                                </label>
                                @php
                                    $eventTime = $event->event_time;
                                    if ($eventTime) {
                                        $hour24 = $eventTime->hour;
                                        $minute = $eventTime->minute;
                                        $hour12 = $hour24 % 12;
                                        if ($hour12 === 0) $hour12 = 12;
                                        $period = $hour24 >= 12 ? 'PM' : 'AM';
                                    } else {
                                        $hour12 = 12;
                                        $minute = 0;
                                        $period = 'AM';
                                    }
                                @endphp
                                <div class="flex gap-2 items-center">
                                    <select id="time_hour" class="form-input-premium appearance-none text-center">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ sprintf('%02d', $i) }}" {{ $i == $hour12 ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <span class="font-bold text-slate-400">:</span>
                                    <select id="time_minute" class="form-input-premium appearance-none text-center">
                                        @for($i = 0; $i < 60; $i += 5)
                                            <option value="{{ sprintf('%02d', $i) }}" {{ $i == $minute ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                        @endfor
                                    </select>
                                    <select id="time_period" class="form-input-premium appearance-none text-center font-bold text-indigo-600">
                                        <option value="AM" {{ $period == 'AM' ? 'selected' : '' }}>AM</option>
                                        <option value="PM" {{ $period == 'PM' ? 'selected' : '' }}>PM</option>
                                    </select>
                                </div>
                                <!-- Hidden input for database-friendly 24h format -->
                                <input type="hidden" name="event_time" id="final_time_24h" value="{{ old('event_time', $event->event_time ? $event->event_time->format('H:i') : '') }}">
                            </div>

                            <!-- Location -->
                            <div class="form-group relative">
                                <label class="form-label-premium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Location Search
                                </label>
                                <input type="text" name="location" id="location" class="form-input-premium" placeholder="Search a city or venue in India..." autocomplete="off" value="{{ old('location', $event->location) }}" required>
                                <div id="suggestions" style="display: none;"></div>
                            </div>
                        </div>

                        <!-- Map Integration -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between px-2">
                                <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">Interactive Map 🗺️</span>
                                <span class="text-[10px] text-slate-400 font-medium italic">Drag marker to refine position</span>
                            </div>
                            <div id="map"></div>
                        </div>

                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $event->latitude) }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $event->longitude) }}">

                        <!-- Description -->
                        <div class="form-group">
                            <label class="form-label-premium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                                Full Description
                            </label>
                            <textarea name="description" rows="6" class="form-input-premium @error('description') border-red-400 @enderror" placeholder="Tell your participants what this event is about..." required>{{ old('description', $event->description) }}</textarea>
                            @error('description') <p class="text-xs text-red-500 mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submission -->
                        <div class="pt-6 flex flex-col sm:flex-row items-center gap-6">
                            <button type="submit" class="w-full sm:w-auto px-10 py-4 bg-indigo-600 text-white font-black rounded-[1.25rem] shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3">
                                <span>Update Event</span>
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </button>
                            <p class="text-xs text-slate-400 font-medium">By updating, your changes will be saved immediately.</p>
                        </div>

                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<!-- Leaflet Infrastructure -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Safety check for map container
    const mapContainer = document.getElementById('map');
    if (!mapContainer) return;

    const map = L.map('map', { scrollWheelZoom: false }).setView([20.5937, 78.9629], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = null;
    const locationInput = document.getElementById('location');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const suggestions = document.getElementById('suggestions');

    // --- 12H TIME LOGIC ---
    const hourSelect = document.getElementById('time_hour');
    const minuteSelect = document.getElementById('time_minute');
    const periodSelect = document.getElementById('time_period');
    const finalTimeInput = document.getElementById('final_time_24h');

    function update24hTime() {
        if (!hourSelect || !minuteSelect || !periodSelect || !finalTimeInput) return;

        let hour = parseInt(hourSelect.value) || 12;
        const minute = minuteSelect.value || "00";
        const period = periodSelect.value || "AM";

        if (period === 'PM' && hour < 12) hour += 12;
        if (period === 'AM' && hour === 12) hour = 0;

        const formattedHour = (hour || 0).toString().padStart(2, '0');
        finalTimeInput.value = `${formattedHour}:${minute}`;
    }

    // Initial time is set by PHP selected attributes

    if (hourSelect) hourSelect.addEventListener('change', update24hTime);
    if (minuteSelect) minuteSelect.addEventListener('change', update24hTime);
    if (periodSelect) periodSelect.addEventListener('change', update24hTime);

    // Set initial time value
    update24hTime();

    // --- MAP LOGIC ---
    function setMarker(lat, lng, text) {
        // Validation: Ensure lat and lng are valid numbers
        const nLat = parseFloat(lat);
        const nLng = parseFloat(lng);

        if (isNaN(nLat) || isNaN(nLng)) return;

        if(!marker) {
            marker = L.marker([nLat, nLng], { draggable: true }).addTo(map);
            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                if (latInput) latInput.value = pos.lat;
                if (lngInput) lngInput.value = pos.lng;
                reverseGeocode(pos.lat, pos.lng);
            });
        } else {
            marker.setLatLng([nLat, nLng]);
        }
        map.setView([nLat, nLng], 14);

        if (latInput) latInput.value = nLat;
        if (lngInput) lngInput.value = nLng;
        if (text && locationInput) locationInput.value = text;
    }

    function reverseGeocode(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (locationInput) locationInput.value = data.display_name || `${lat}, ${lng}`;
            })
            .catch(() => {});
    }

    let timer;
    if (locationInput) {
        locationInput.addEventListener('input', function() {
            clearTimeout(timer);
            const query = this.value;
            if(query.length < 3) { if(suggestions) suggestions.style.display='none'; return; }
            timer = setTimeout(() => {
                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=IN&addressdetails=1&limit=5`)
                    .then(res => res.json())
                    .then(data => {
                        if (!suggestions) return;
                        suggestions.innerHTML = '';
                        data.forEach(place => {
                            const div = document.createElement('div');
                            div.textContent = place.display_name;
                            div.addEventListener('click', () => {
                                setMarker(place.lat, place.lon, place.display_name);
                                suggestions.style.display='none';
                            });
                            suggestions.appendChild(div);
                        });
                        suggestions.style.display = data.length ? 'block' : 'none';
                    });
            }, 300);
        });
    }

    document.addEventListener('click', (e) => {
        if(locationInput && !locationInput.contains(e.target) && suggestions && !suggestions.contains(e.target)) {
            suggestions.style.display='none';
        }
    });

    // Check if we have existing coordinates to restore
    const initialLat = latInput ? latInput.value : '';
    const initialLng = lngInput ? lngInput.value : '';
    if(initialLat && initialLng) {
        setMarker(initialLat, initialLng, locationInput ? locationInput.value : '');
    }

    map.on('click', function(e){
        const { lat, lng } = e.latlng;
        setMarker(lat, lng);
        reverseGeocode(lat, lng);
    });
});
</script>
@endsection
