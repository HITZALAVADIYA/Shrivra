@extends('layouts.app')

@section('content')
<div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen"
         x-cloak
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden backdrop-blur-sm">
    </div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 transition-transform duration-300 lg:translate-x-0 lg:static shadow-xl">
        @include('partials.sidebar')
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50">

        <!-- Header -->
        @include('partials.header')

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-10">
            <div class="max-w-7xl mx-auto">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-slate-900">Event Report Results</h1>
                    <p class="text-slate-600 mt-2">
                        Showing events from <span class="font-semibold">{{ $startDate->format('M d, Y') }}</span> to <span class="font-semibold">{{ $endDate->format('M d, Y') }}</span>
                    </p>
                </div>

                <!-- Summary Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-white rounded-lg shadow-md border border-slate-200 p-6">
                        <div class="text-sm text-slate-600 font-medium">Total Events</div>
                        <div class="text-3xl font-bold text-slate-900 mt-2">{{ $events->count() }}</div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md border border-slate-200 p-6">
                        <div class="text-sm text-slate-600 font-medium">Date Range</div>
                        <div class="text-lg font-bold text-slate-900 mt-2">{{ (int) ($startDate->diffInDays($endDate) + 1) }} days</div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md border border-slate-200 p-6">
                        <div class="text-sm text-slate-600 font-medium">Total Participants</div>
                        <div class="text-3xl font-bold text-slate-900 mt-2">{{ $events->sum(fn($e) => $e->users->count()) }}</div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 mb-6">
                    <form action="{{ route('admin.reports.export-csv') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="start_date" value="{{ $startDate->format('Y-m-d') }}">
                        <input type="hidden" name="end_date" value="{{ $endDate->format('Y-m-d') }}">
                        <button
                            type="submit"
                            class="px-6 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition flex items-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Download CSV
                        </button>
                    </form>

                    <a
                        href="{{ route('admin.reports.index') }}"
                        class="px-6 py-2 bg-slate-200 text-slate-800 rounded-lg font-medium hover:bg-slate-300 transition"
                    >
                        New Report
                    </a>

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="px-6 py-2 bg-slate-300 text-slate-800 rounded-lg font-medium hover:bg-slate-400 transition"
                    >
                        Dashboard
                    </a>
                </div>

                <!-- Events Table -->
                @if ($events->count() > 0)
                    <div class="bg-white rounded-lg shadow-md border border-slate-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200">
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Event Title</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Manager</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Date & Time</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Location</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-4 text-center text-xs font-bold text-slate-700 uppercase tracking-wider">Participants</th>
                                        <th class="px-6 py-4 text-center text-xs font-bold text-slate-700 uppercase tracking-wider">Code</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach ($events as $event)
                                        <tr class="hover:bg-slate-50 transition">
                                            <td class="px-6 py-4">
                                                <div class="font-medium text-slate-900">{{ $event->title }}</div>
                                                <div class="text-sm text-slate-600 line-clamp-1">{{ $event->description }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="font-medium text-slate-900">{{ $event->manager?->name ?? 'N/A' }}</div>
                                                <div class="text-sm text-slate-600">{{ $event->manager?->email ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="font-medium text-slate-900">{{ $event->event_date?->format('M d, Y') ?? 'N/A' }}</div>
                                                <div class="text-sm text-slate-600">{{ $event->event_time?->format('H:i') ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-sm text-slate-700">{{ $event->location ?? 'N/A' }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                                    {{ $event->category ?? 'Uncategorized' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                                    {{ $event->users->count() }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <code class="bg-slate-100 px-2 py-1 rounded text-xs font-mono text-slate-900">
                                                    {{ $event->unique_code ?? 'N/A' }}
                                                </code>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-lg shadow-md border border-slate-200 p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-slate-900 mb-2">No Events Found</h3>
                        <p class="text-slate-600 mb-6">There are no events scheduled within the selected date range.</p>
                        <a
                            href="{{ route('admin.reports.index') }}"
                            class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition"
                        >
                            Adjust Date Range
                        </a>
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
