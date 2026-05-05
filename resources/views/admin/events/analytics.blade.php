@extends('layouts.app')

@section('content')
<div class="bg-[#f8fafc] text-slate-900 antialiased" x-data="analyticsApp()">

    <style>
        [x-cloak] { display: none !important; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            letter-spacing: -0.02em;
        }

        /* Premium Styling Variables */
        :root {
            --primary: #4f46e5;
            --glass: rgba(255, 255, 255, 0.85);
            --border: #f1f5f9;
        }

        /* Glassmorphism Navigation */
        .glass-header {
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
        }

        /* Compact Chart Containers */
        .chart-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #f1f5f9;
            padding: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .chart-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        /* Fix Chart Height */
        .chart-wrapper {
            position: relative;
            height: 220px; /* Reduced height for "short" charts */
            width: 100%;
        }

        /* Stat Cards */
        .stat-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 99px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 0.875rem;
            color: #64748b;
            padding: 8px 16px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.2s;
        }

        .btn-back:hover {
            color: var(--primary);
            border-color: #c7d2fe;
            background: #f5f3ff;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>

<div class="flex min-h-screen w-full">

    <!-- Sidebar Navigation -->
    <aside class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transform transition-transform duration-300 lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        @include('partials.sidebar')
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 lg:ml-72 flex flex-col min-w-0">

        <!-- Top Header -->
        <header class="h-20 glass-header flex items-center justify-between px-6 lg:px-10 sticky top-0 z-40 w-full">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                <h2 class="text-lg font-black text-slate-900 tracking-tight">Event Analytics 📈</h2>
            </div>

            @auth
            <div class="relative" x-data="{ open: false }">

                <!-- Trigger -->
                <button
                    type="button"
                    @click.stop="open = !open"
                    class="flex items-center gap-3 p-1 rounded-full
                           hover:bg-slate-50 transition-all
                           border border-transparent hover:border-slate-100"
                >
                    <div class="h-10 w-10 rounded-full overflow-hidden
                                border-2 border-white shadow-sm ring-1 ring-slate-100">
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff"
                            class="h-full w-full object-cover"
                        >
                    </div>

                    <div class="hidden md:block text-left">
                        <p class="text-sm font-bold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-400">Premium Plan</p>
                    </div>

                    <svg
                        class="w-4 h-4 text-slate-400 transition-transform duration-200"
                        :class="{ 'rotate-180': open }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Dropdown -->
                <div
                    x-cloak
                    x-show="open"
                    @click.outside="open = false"
                    x-transition
                    class="absolute right-0 mt-3 w-64 bg-white
                           rounded-2xl shadow-2xl border border-slate-100
                           z-50"
                >

                    <div class="px-5 py-3 border-b">
                        <p class="text-sm font-bold text-slate-900 truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-slate-400 truncate">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-5 py-3 text-sm hover:bg-slate-50"
                       @click="open = false">
                        Admin Dashboard
                    </a>
                    @endif

                    <a href="{{ route('profile') }}"
                       class="block px-5 py-3 text-sm hover:bg-slate-50"
                       @click="open = false">
                        Public Profile
                    </a>

                    <a href="{{ route('settings') }}"
                       class="block px-5 py-3 text-sm hover:bg-slate-50"
                       @click="open = false">
                        Security Settings
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full text-left px-5 py-3 text-sm text-red-600 hover:bg-red-50"
                        >
                            Sign Out
                        </button>
                    </form>

                </div>
            </div>
            @endauth
        </header>

        <main class="p-6 lg:p-10 max-w-7xl w-full mx-auto space-y-10">

            <!-- Back & Label -->
            <div class="flex items-center justify-between">
                <a href="#" class="btn-back">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Workspace
                </a>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-white px-4 py-2 rounded-full border border-slate-100 shadow-sm">Smart Metrics 📈</span>
            </div>

            <!-- Page Title -->
            <div class="space-y-2">
                <h1 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tighter leading-none">Management_Insights 📊</h1>
                <p class="text-slate-500 font-medium text-lg">Detailed breakdown of your event engagement and growth metrics.</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('admin.event.add') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Create Event
                </a>
                <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white font-semibold rounded-xl hover:bg-emerald-700 transition-colors shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    View Events
                </a>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-600 text-white font-semibold rounded-xl hover:bg-slate-700 transition-colors shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path></svg>
                    Manager Dashboard
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat 1 -->
                <div class="bg-white rounded-[24px] p-6 border border-slate-100 shadow-sm hover:shadow-lg transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="stat-badge bg-emerald-50 text-emerald-600">Total 📅</span>
                    </div>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter">{{ $chartData['totalEvents'] }}</h3>
                    <p class="text-sm font-bold text-slate-400 mt-1 uppercase tracking-wider">Events Hosted</p>
                </div>

                <!-- Stat 2 -->
                <div class="bg-white rounded-[24px] p-6 border border-slate-100 shadow-sm hover:shadow-lg transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                        </div>
                        <span class="stat-badge bg-indigo-50 text-indigo-600">Active 👥</span>
                    </div>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter">{{ $chartData['totalParticipants'] }}</h3>
                    <p class="text-sm font-bold text-slate-400 mt-1 uppercase tracking-wider">Total Participants</p>
                </div>

                <!-- Stat 3 -->
                <div class="bg-white rounded-[24px] p-6 border border-slate-100 shadow-sm hover:shadow-lg transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-violet-50 text-violet-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="stat-badge bg-violet-50 text-violet-600">Verified ✅</span>
                    </div>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter">{{ $chartData['totalConfirmedUsers'] }}</h3>
                    <p class="text-sm font-bold text-slate-400 mt-1 uppercase tracking-wider">Confirmed Attendees</p>
                </div>
            </div>

            <!-- Charts Section (Optimized Height) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">

                <!-- Chart 1: Line Chart -->
                <div class="chart-card">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">Event Creation Trend 📈</h3>
                            <p class="text-xs font-bold text-slate-400">Monthly Event Creation Pattern</p>
                        </div>
                        <div class="p-2 bg-slate-50 rounded-lg text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M7 12l3-3 3 3 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>

                <!-- Chart 2: Bar Chart -->
                <div class="chart-card">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">Event Popularity 🏆</h3>
                            <p class="text-xs font-bold text-slate-400">Participant Count by Event</p>
                        </div>
                        <div class="p-2 bg-slate-50 rounded-lg text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                    </div>
                    <div class="chart-wrapper">
                        @if(count($chartData['eventParticipation']) > 0)
                            <canvas id="participationBarChart"></canvas>
                        @else
                            <div class="flex items-center justify-center h-full text-slate-400">
                                <div class="text-center">
                                    <svg class="w-12 h-12 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    <p class="text-sm font-medium">No event participation data yet</p>
                                    <p class="text-xs text-slate-300 mt-1">Events need participants to show popularity data</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Chart 3: Category Distribution -->
                <div class="chart-card">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">Event Categories 📂</h3>
                            <p class="text-xs font-bold text-slate-400">Distribution by Category</p>
                        </div>
                        <div class="p-2 bg-slate-50 rounded-lg text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                    </div>
                    <div class="chart-wrapper">
                        @if(count($chartData['eventCategories']) > 0)
                            <canvas id="categoryChart"></canvas>
                        @else
                            <div class="flex items-center justify-center h-full text-slate-400">
                                <div class="text-center">
                                    <svg class="w-12 h-12 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <p class="text-sm font-medium">No categorized events yet</p>
                                    <p class="text-xs text-slate-300 mt-1">Add categories to your events to see the distribution</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Chart 4: User Breakdown (Span 2) -->
                <div class="chart-card lg:col-span-2 xl:col-span-2">
                    <div class="flex items-center gap-10">
                        <div class="w-full lg:w-1/3">
                            <h3 class="text-lg font-black text-slate-900 mb-2">User Engagement 🥧</h3>
                            <p class="text-sm text-slate-500 mb-6 font-medium leading-relaxed">Users who have joined your events vs those who haven't participated yet.</p>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between px-4 py-3 bg-indigo-50 rounded-2xl border border-indigo-100">
                                    <span class="text-xs font-black text-indigo-700 uppercase">Active Participants</span>
                                    @php
                                    $totalUsers = $chartData['pieChartData']['confirmed'] + $chartData['pieChartData']['pending'];
                                    @endphp
                                    <span class="text-sm font-black">{{ $totalUsers > 0 ? round(($chartData['pieChartData']['confirmed'] / $totalUsers) * 100) : 0 }}%</span>
                                </div>
                                <div class="flex items-center justify-between px-4 py-3 bg-slate-50 rounded-2xl border border-slate-100">
                                    <span class="text-xs font-black text-slate-500 uppercase">Non-Participants</span>
                                    <span class="text-sm font-black">{{ $totalUsers > 0 ? round(($chartData['pieChartData']['pending'] / $totalUsers) * 100) : 0 }}%</span>
                                </div>
                            </div>
                        </div>
                        <div class="hidden lg:block w-px h-48 bg-slate-100"></div>
                        <div class="flex-1 chart-wrapper" style="height: 250px;">
                            <canvas id="statusDoughnutChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const chartData = @json($chartData ?? []);

    if (typeof Chart === "undefined") {
        console.error("Chart.js not loaded");
        return;
    }

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = "#94a3b8";

    /* =======================
       1️⃣ MONTHLY LINE CHART
    ======================== */
    const monthlyCanvas = document.getElementById("monthlyTrendChart");
    if (monthlyCanvas && chartData.monthlyEvents) {

        new Chart(monthlyCanvas, {
            type: "line",
            data: {
                labels: chartData.monthlyEvents.map(m => m.month),
                datasets: [{
                    data: chartData.monthlyEvents.map(m => m.count),
                    borderColor: "#4f46e5",
                    backgroundColor: "rgba(79,70,229,0.1)",
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    }

    /* =======================
       2️⃣ PARTICIPATION BAR CHART
    ======================== */
    const participationCanvas = document.getElementById("participationBarChart");
    if (participationCanvas && chartData.eventParticipation && chartData.eventParticipation.length > 0) {

        new Chart(participationCanvas, {
            type: "bar",
            data: {
                labels: chartData.eventParticipation.map(e => e.event),
                datasets: [{
                    label: "Participants",
                    data: chartData.eventParticipation.map(e => e.participants),
                    backgroundColor: [
                        "#4f46e5","#10b981","#3b82f6",
                        "#f59e0b","#ef4444","#8b5cf6",
                        "#06b6d4","#14b8a6","#f97316"
                    ],
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { font: { size: 11, weight: 600 }, color: "#64748b" },
                        grid: { color: "#f1f5f9", drawBorder: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { font: { size: 11, weight: 600 }, color: "#64748b" },
                        grid: { color: "#f1f5f9", drawBorder: false }
                    }
                }
            }
        });
    }

    /* =======================
       3️⃣ CATEGORY PIE
    ======================== */
    const categoryCanvas = document.getElementById("categoryChart");
    if (categoryCanvas && chartData.eventCategories && chartData.eventCategories.length > 0) {

        new Chart(categoryCanvas, {
            type: "pie",
            data: {
                labels: chartData.eventCategories.map(c => c.category),
                datasets: [{
                    data: chartData.eventCategories.map(c => c.count),
                    backgroundColor: [
                        "#4f46e5","#10b981","#f59e0b",
                        "#ef4444","#8b5cf6","#06b6d4"
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

    /* =======================
       4️⃣ USER STATUS DOUGHNUT
    ======================== */
    const statusCanvas = document.getElementById("statusDoughnutChart");
    if (statusCanvas && chartData.pieChartData) {

        new Chart(statusCanvas, {
            type: "doughnut",
            data: {
                labels: ["Active Participants", "Non-Participants"],
                datasets: [{
                    data: [
                        chartData.pieChartData.confirmed || 0,
                        chartData.pieChartData.pending || 0
                    ],
                    backgroundColor: ["#4f46e5", "#f1f5f9"],
                    cutout: "70%"
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

});
</script>

</body>
</html>