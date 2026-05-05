<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;

/**
 * FILE: app/Http/Controllers/DashboardController.php
 * PURPOSE: Central hub for user landing pages.
 * USE: Determines the user's role upon login and gathers all the statistics and 
 * data needed to populate their specific dashboard view.
 */
class DashboardController extends Controller
{
    public function index()
    {
        // Kick them back to login if they aren't authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $data = [];

        // Logic split: Prepare data based on whether user is an admin or standard user
        if ($user->role === 'admin') {
            // Admin dashboard data: Events they manage and overall platform stats
            $managedEvents = $user->managedEvents()->with('users')->get();
            $totalEvents = $managedEvents->count();
            // Sum up the count of all users joined across all their events
            $totalParticipants = $managedEvents->sum(fn($event) => $event->users->count());
            // Find events that haven't happened yet
            $activeEvents = $managedEvents->where('event_date', '>=', now())->count();
            // Call the private helper function below to calculate growth
            $avgGrowth = $this->calculateAvgGrowth($managedEvents);

            $data = compact('managedEvents', 'totalEvents', 'totalParticipants', 'activeEvents', 'avgGrowth');
        } else {
            // Regular user dashboard data: Events they are part of
            $joinedEvents = $user->joinedEvents()->with('users')->get();
            
            // Find up to 5 upcoming events that the user has NOT joined yet
            $upcomingEvents = Event::where('event_date', '>=', now())->whereDoesntHave('users', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->take(5)->get();

            $data = compact('joinedEvents', 'upcomingEvents');
        }

        // Return the correct view with the prepared data array
        if ($user->role === 'admin') {
            return view('admin.dashboard', array_merge($data, ['filter' => 'all']));
        } else {
            return view('user.dashboard', $data);
        }
    }

    /**
     * Helper to calculate the percentage growth of event participants over the last 30 days.
     */
    private function calculateAvgGrowth($events)
    {
        // Simple calculation - in real app, this would be more complex
        if ($events->isEmpty()) return 0;

        // Split events into two groups: last 30 days vs everything before that
        $recentEvents = $events->where('created_at', '>=', now()->subDays(30));
        $olderEvents = $events->where('created_at', '<', now()->subDays(30));

        if ($olderEvents->isEmpty()) return 0;

        // Get average number of participants per event in both timeframes
        $recentAvg = $recentEvents->avg(fn($e) => $e->users->count()) ?: 0;
        $olderAvg = $olderEvents->avg(fn($e) => $e->users->count()) ?: 0;

        if ($olderAvg == 0) return 0;

        // Math formula: ((New - Old) / Old) * 100
        return round((($recentAvg - $olderAvg) / $olderAvg) * 100, 1);
    }
}