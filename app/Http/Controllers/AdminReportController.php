<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * File: App\Http\Controllers\AdminReportController.php
 * Purpose: Handles admin report generation, filtering, and exporting functionality.
 * Use: Allows administrators to view events within a date range and export as CSV.
 */
class AdminReportController extends Controller
{
    /**
     * Display the report filter form.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * Generate and display filtered events based on date range.
     *
     * @param Request $request The HTTP request containing filter criteria
     * @return \Illuminate\View\View
     */
    public function filter(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date'   => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ], [
            'end_date.after_or_equal' => 'The end date must be on or after the start date.',
        ]);

        // Parse dates and set end_date to end of day for inclusive filtering
        $startDate = Carbon::createFromFormat('Y-m-d', $validated['start_date'])->startOfDay();
        $endDate = Carbon::createFromFormat('Y-m-d', $validated['end_date'])->endOfDay();

        try {
            // Fetch events within the date range using Eloquent
            $events = Event::with(['manager', 'users'])
                ->whereBetween('event_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderBy('event_date', 'asc')
                ->orderBy('event_time', 'asc')
                ->get();

            // Return the filtered results view
            return view('admin.reports.results', compact('events', 'startDate', 'endDate'));
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Event report filtering failed', [
                'start_date' => $validated['start_date'],
                'end_date'   => $validated['end_date'],
                'error'      => $e->getMessage(),
            ]);

            // Redirect back with error message
            return back()
                ->withInput()
                ->withErrors(['general' => 'Failed to generate report. Please try again.']);
        }
    }

    /**
     * Export filtered events as CSV file.
     *
     * @param Request $request The HTTP request containing filter criteria
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportCsv(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date'   => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        // Parse dates
        $startDate = Carbon::createFromFormat('Y-m-d', $validated['start_date'])->startOfDay();
        $endDate = Carbon::createFromFormat('Y-m-d', $validated['end_date'])->endOfDay();

        try {
            // Fetch events within the date range
            $events = Event::with(['manager', 'users'])
                ->whereBetween('event_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->orderBy('event_date', 'asc')
                ->orderBy('event_time', 'asc')
                ->get();

            // Generate CSV filename with date range
            $filename = "events_report_" . $startDate->format('Y-m-d') . "_to_" . $endDate->format('Y-m-d') . ".csv";

            // Create a response for streaming CSV
            return response()->streamDownload(function () use ($events) {
                // Open output stream
                $handle = fopen('php://output', 'w');

                // Write CSV header
                fputcsv($handle, [
                    'Event ID',
                    'Title',
                    'Description',
                    'Manager',
                    'Manager Email',
                    'Event Date',
                    'Event Time',
                    'Location',
                    'Latitude',
                    'Longitude',
                    'Category',
                    'Unique Code',
                    'Participants Count',
                    'Created At',
                ]);

                // Write event data
                foreach ($events as $event) {
                    fputcsv($handle, [
                        $event->id,
                        $event->title,
                        $event->description,
                        $event->manager?->name ?? 'N/A',
                        $event->manager?->email ?? 'N/A',
                        $event->event_date?->format('Y-m-d') ?? 'N/A',
                        $event->event_time?->format('H:i') ?? 'N/A',
                        $event->location ?? 'N/A',
                        $event->latitude ?? 'N/A',
                        $event->longitude ?? 'N/A',
                        $event->category ?? 'N/A',
                        $event->unique_code ?? 'N/A',
                        $event->users->count(),
                        $event->created_at->format('Y-m-d H:i:s'),
                    ]);
                }

                // Close the stream
                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Event report CSV export failed', [
                'start_date' => $validated['start_date'],
                'end_date'   => $validated['end_date'],
                'error'      => $e->getMessage(),
            ]);

            // Redirect back with error message
            return back()
                ->withInput()
                ->withErrors(['general' => 'Failed to export report. Please try again.']);
        }
    }
}
