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
            <div class="max-w-4xl mx-auto">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-slate-900">Event Reports</h1>
                    <p class="text-slate-600 mt-2">Filter and export event data by date range</p>
                </div>

                <!-- Report Filter Card -->
                <div class="bg-white rounded-lg shadow-md border border-slate-200">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-slate-900 mb-6">Generate Report</h2>

                        @if ($errors->any())
                            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <h3 class="text-sm font-semibold text-red-900 mb-2">There were some errors:</h3>
                                <ul class="text-sm text-red-800 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.reports.filter') }}" method="POST" class="space-y-6">
                            @csrf

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Start Date Field -->
                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-slate-700 mb-2">
                                        Start Date <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="start_date"
                                        name="start_date"
                                        value="{{ old('start_date', now()->subMonth()->format('Y-m-d')) }}"
                                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                        required
                                    >
                                    @error('start_date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- End Date Field -->
                                <div>
                                    <label for="end_date" class="block text-sm font-medium text-slate-700 mb-2">
                                        End Date <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="end_date"
                                        name="end_date"
                                        value="{{ old('end_date', now()->format('Y-m-d')) }}"
                                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                        required
                                    >
                                    @error('end_date')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800">
                                <strong>✓ Tip:</strong> Select a date range to view all events scheduled within that period. You can then download the results as a CSV file.
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-4 pt-4">
                                <button
                                    type="submit"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition flex items-center gap-2"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Generate Report
                                </button>

                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    class="px-6 py-2 bg-slate-200 text-slate-800 rounded-lg font-medium hover:bg-slate-300 transition"
                                >
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="mt-6 p-4 bg-slate-100 border border-slate-300 rounded-lg text-sm text-slate-700">
                    <strong>ℹ️ Information:</strong> This report shows all events scheduled within the selected date range, including event details, manager information, and participant count.
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
