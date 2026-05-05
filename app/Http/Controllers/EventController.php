<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * File: App\Http\Controllers\EventController.php
 * Purpose: Handles all core business logic related to Events.
 * Use: This controller manages event creation, viewing, joining, editing, deletion, 
 * and generating analytics for the dashboard.
 */
class EventController extends Controller
{
    /* =======================
     * CREATE EVENT
     * ======================= */

    /**
     * Display the form to add a new event.
     *
     * @return \Illuminate\View\View
     */
    public function add()
    {
        // Renders the blade template containing the event creation form
        return view('admin.event.add');
    }

    /**
     * Store a newly created event in storage.
     *
     * @param Request $request The HTTP request containing event data
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validate incoming request data to ensure database integrity
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'nullable|string|max:255',
            'event_date'  => 'nullable|date',
            'event_time'  => 'nullable|date_format:H:i',
            'location'    => 'nullable|string|max:255',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        // 2. Append system-generated fields before saving
        $validated['manager_id']  = Auth::id(); // Link the event to the currently logged-in manager
        $validated['unique_code'] = $this->generateUniqueCode(); // Generate an 8-character join code

        try {
            // 3. Attempt to insert the record into the database
            $event = Event::create($validated);

            // 4. On success, redirect to the dashboard with a success message containing the code
            return redirect()
                ->route('admin.dashboard')
                ->with('success', "Event created successfully! Code: {$event->unique_code}");
        } catch (\Exception $e) {
            // 5. On failure, log the error for debugging purposes
            Log::error('Event creation failed', [
                'user_id' => Auth::id(),
                'data' => $validated,
                'error' => $e->getMessage(),
            ]);

            // 6. Redirect back to the form, preserving the user's input, and display an error
            return back()
                ->withInput()
                ->withErrors(['general' => 'Failed to create event. Please try again.']);
        }
    }

    /* =======================
     * VIEW EVENTS
     * ======================= */

    /**
     * Display a listing of all events.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch all events, eager loading 'manager' and 'users' relationships to prevent N+1 query problems
        $events = Event::with(['manager', 'users'])
            ->latest() // Order by created_at descending
            ->get();

        return view('events.index', compact('events'));
    }

    /**
     * Display events that the authenticated user has actively joined.
     *
     * @return \Illuminate\View\View
     */
    public function joined()
    {
        // Query the pivot table relationship to get only the events the current user belongs to
        $events = Auth::user()
            ->joinedEvents()
            ->with(['manager', 'users'])
            ->latest()
            ->get();

        return view('events.index', compact('events'));
    }

    /**
     * Display the specified event.
     *
     * @param Event $event The event instance (Route Model Binding automatically fetches it)
     * @return \Illuminate\View\View
     */
    public function show(Event $event)
    {
        // Load relationships needed for the view
        $event->load(['manager', 'users']);

        return view('events.show', compact('event'));
    }

    /* =======================
     * JOIN EVENT
     * ======================= */

    /**
     * Display the form to join an event (where the user enters a code).
     *
     * @return \Illuminate\View\View
     */
    public function join()
    {
        return view('event.join');
    }

    /**
     * Join an event using a unique code.
     *
     * @param Request $request The HTTP request containing the unique code
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function joinEvent(Request $request)
    {
        // 1. Verify the submitted code actually exists in the events table
        $request->validate([
            'unique_code' => 'required|string|exists:events,unique_code',
        ]);

        // 2. Retrieve the event and the currently logged-in user
        $event = Event::where('unique_code', $request->unique_code)->firstOrFail();
        $user  = Auth::user();

        // 3. Prevent duplicate joins: Check if the user is already attached to this event
        if ($user->joinedEvents()->where('event_id', $event->id)->exists()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already joined this event.',
                ], 400);
            }
            return back()->withErrors([
                'unique_code' => 'You have already joined this event.',
            ]);
        }

        // 4. Attach user to event securely within a database transaction
        // Transactions ensure that if something fails halfway, the database rolls back to its previous state
        DB::transaction(function () use ($user, $event) {
            $user->joinedEvents()->attach($event->id);
        });

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Event is confirmed!',
            ]);
        }

        return redirect()
            ->route('events.index')
            ->with('success', "Successfully joined: {$event->title}");
    }

    /* =======================
     * REMOVE PARTICIPANT
     * ======================= */

    /**
     * Remove a user from an event (admin-only action)
     *
     * @param Event $event
     * @param \\App\\Models\\User $user
     * @return \\Illuminate\\Http\\RedirectResponse
     */
    public function removeUser(Event $event, User $user)
    {
        // Confirm admin or manager permissions on the event
        $this->authorize('update', $event);

        if (!$event->users->contains($user->id)) {
            return back()->with('error', "User {$user->name} is not part of this event.");
        }

        $event->users()->detach($user->id);

        return back()->with('success', "User {$user->name} removed from {$event->title}.");
    }

    /* =======================
     * EDIT / UPDATE
     * ======================= */

    /**
     * Show the form for editing the specified event.
     *
     * @param Event $event The event instance
     * @return \Illuminate\View\View
     */
    public function edit(Event $event)
    {
        // Ensure the current user has permission to edit this specific event (via EventPolicy)
        $this->authorize('update', $event);

        return view('admin.event.edit', compact('event'));
    }

    /**
     * Update the specified event in storage.
     *
     * @param Request $request The HTTP request containing updated event data
     * @param Event $event The event instance
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Event $event)
    {
        // Ensure the current user has permission to update this specific event
        $this->authorize('update', $event);

        // Validate the new data
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'nullable|string|max:255',
            'event_date'  => 'nullable|date',
            'event_time'  => 'nullable|date_format:H:i',
            'location'    => 'nullable|string|max:255',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        // Apply the updates to the database
        $event->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', '✅ Event Edited Successfully! 🎉');
    }

    /* =======================
     * DELETE
     * ======================= */

    /**
     * Remove the specified event from storage.
     *
     * @param Event $event The event instance
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Event $event)
    {
        // Ensure the current user has permission to delete this specific event
        $this->authorize('delete', $event);

        // Remove the record from the database
        $event->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Event deleted successfully!');
    }

    /* =======================
     * HELPERS
     * ======================= */

    /**
     * Display analytics for events managed by the authenticated manager.
     * Gathers various metrics to populate dashboard charts.
     *
     * @return \Illuminate\View\View
     */
    public function analytics()
    {
        // Metric 1: Total events created by the currently authenticated manager
        $totalEvents = Event::where('manager_id', Auth::id())->count();

        // Metric 2: Total users across the platform who have joined AT LEAST one event
        $totalConfirmedUsers = User::whereHas('joinedEvents')->count();

        // Metric 3: Total number of join actions across all events owned by this manager
        $totalParticipants = Event::where('manager_id', Auth::id())
            ->withCount('users')
            ->get()
            ->sum('users_count');

        // Chart Data 1: Bar chart mapping specific events to their participant counts
        $eventParticipation = Event::where('manager_id', Auth::id())
            ->withCount('users')
            ->get()
            ->map(function ($event) {
                return [
                    'event' => $event->title,
                    'participants' => $event->users_count,
                ];
            });

        // Chart Data 2: Group events by category to see which types are most common
        $eventCategories = Event::where('manager_id', Auth::id())
            ->select('category', DB::raw('COUNT(*) as count'))
            ->whereNotNull('category')
            ->groupBy('category')
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category ?: 'Uncategorized',
                    'count' => $item->count,
                ];
            });

        // Chart Data 3: Line chart data showing how many events were created each month
        $monthlyEvents = Event::where('manager_id', Auth::id())
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                // Convert raw month/year numbers into a readable format (e.g., "Jan 2026")
                return [
                    'month' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'count' => $item->count,
                ];
            });

        // Chart Data 4: Doughnut chart comparing users who joined vs users who haven't joined yet
        // Confirmed: users who have joined at least one of this specific manager's events
        $confirmedUsers = User::whereHas('joinedEvents', function($query) {
            $query->where('manager_id', Auth::id());
        })->count();
        
        $totalUsers = User::count();
        $pendingUsers = $totalUsers - $confirmedUsers; // Users on platform who haven't joined manager's events
        
        $pieChartData = [
            'confirmed' => $confirmedUsers,
            'pending' => $pendingUsers,
        ];

        // Bundle all metrics together to pass to the view
        $chartData = [
            'totalEvents' => $totalEvents,
            'totalConfirmedUsers' => $totalConfirmedUsers,
            'totalParticipants' => $totalParticipants,
            'eventParticipation' => $eventParticipation,
            'eventCategories' => $eventCategories,
            'monthlyEvents' => $monthlyEvents,
            'pieChartData' => $pieChartData,
        ];

        return view('admin.events.analytics', compact('chartData'));
    }

    /**
     * Generate a random, unique 8-character string for users to join events.
     *
     * @return string The generated unique code
     */
    private function generateUniqueCode(): string
    {
        do {
            // Generate a random 8 character string and make it uppercase
            $code = Str::upper(Str::random(8));
        // Keep generating until we find a code that doesn't already exist in the database
        } while (Event::where('unique_code', $code)->exists());

        return $code;
    }
}