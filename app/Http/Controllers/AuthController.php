<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Event;
use Illuminate\Validation\ValidationException;

/**
 * FILE: app/Http/Controllers/AuthController.php
 * PURPOSE: Manages the authentication flow and user profiles.
 * USE: Handles login, registration, logout, and profile updates for both users and admins.
 */
class AuthController extends Controller
{
    /**
     * Display the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLogin()
    {
        // Returns the blade template located at resources/views/auth/login.blade.php
        return view('auth.login');
    }

    /**
     * Handle user login attempt.
     *
     * @param Request $request The HTTP request containing login credentials
     * @return \Illuminate\Http\RedirectResponse
     * @throws ValidationException When authentication fails
     */
    public function login(Request $request)
    {
        // Ensure the user provided an email and password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log the user in using Laravel's Auth facade
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            // Redirect based on the user's role
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/user/dashboard');
            }
        }

        // If Auth::attempt fails, throw an error back to the login page
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    /**
     * Display the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegister()
    {
        // Returns the blade template located at resources/views/auth/register.blade.php
        return view('auth.register');
    }

    /**
     * Handle user registration.
     *
     * @param Request $request The HTTP request containing registration data
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // Validate incoming data - explicitly reject admin role from being passed here
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Security check: prevent role parameter manipulation (Mass Assignment Protection)
        // If a malicious user tries to inject a 'role=admin' payload, block them.
        if ($request->has('role') && $request->input('role') === 'admin') {
            return back()->withErrors(['role' => 'You cannot register as an admin. Contact the system administrator.']);
        }

        // Create user with forced 'user' role
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Securely hash the password
            'actual_password' => $request->password, // (Note: Storing plaintext passwords is historically discouraged, but keeping it as requested)
            'role' => 'user', // Always set to 'user' - no exceptions
            'status' => 'active',
        ]);

        // Automatically log the user in after successful registration
        Auth::login($user);

        // All registered users go to user dashboard
        return redirect('/user/dashboard');
    }

    /**
     * Handle user logout.
     *
     * @param Request $request The HTTP request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Log the user out of the application
        Auth::logout();
        // Invalidate the session to clear out user data
        $request->session()->invalidate();
        // Regenerate the CSRF token to prevent session fixation attacks
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    /**
     * Show the forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Send the password reset link to the user email.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }

    /**
     * Show the password reset form.
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Reset the user password.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->password = Hash::make($password);
                $user->actual_password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }

        return back()->withErrors(['email' => [__($status)]]);
    }

    /**
     * Display the user dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function userDashboard()
    {
        // Fetch events the currently logged-in user has joined
        $joinedEvents = Auth::user()->joinedEvents;
        return view('user.dashboard', compact('joinedEvents'));
    }

    /**
     * Display the admin dashboard with optional filtering.
     *
     * @param Request $request The HTTP request containing filter parameters
     * @return \Illuminate\View\View
     */
    public function managerDashboard(Request $request)
    {
        // Get the 'filter' parameter from the URL, default to 'all' if not present
        $filter = $request->get('filter', 'all');

        // Fetch events managed by the currently logged-in admin
        $managedEvents = Event::with('users')
            ->where('manager_id', Auth::id())
            // Conditional query: Only run if filter is 'active'
            ->when($filter === 'active', fn ($q) =>
                $q->whereDate('event_date', '>=', now())
            )
            // Conditional query: Only run if filter is 'drafts'
            ->when($filter === 'drafts', fn ($q) =>
                $q->whereNull('event_date')
            )
            ->latest() // Order by created_at descending
            ->get();

        return view('admin.dashboard', compact('managedEvents', 'filter'));
    }

    /**
     * Display the user profile page.
     *
     * @return \Illuminate\View\View
     */
    public function profile()
    {
        return view('auth.profile');
    }

    /**
     * Display the user settings page.
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        return view('auth.settings');
    }

    /**
     * Update user settings.
     *
     * @param Request $request The HTTP request containing settings data
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateSettings(Request $request)
    {
        // Validate that email_notifications is a boolean (true/false, 1/0)
        $request->validate([
            'email_notifications' => 'required|boolean',
        ]);

        $user = auth()->user();
        $user->update([
            'email_notifications' => $request->email_notifications,
        ]);

        // If they enabled notifications, send them a confirmation email
        if ($request->email_notifications) {
            \Mail::to($user->email)->send(new \App\Mail\EmailNotificationsEnabled($user));
        }

        return redirect()->route('settings')->with('success', 'Settings updated successfully!');
    }

    /**
     * Show the logged-in user change password page.
     */
    public function showChangePasswordForm()
    {
        return view('auth.passwords.change');
    }

    /**
     * Update password for logged in user.
     */
    public function updateChangePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match our records.']);
        }

        $user->password = Hash::make($request->password);
        $user->actual_password = $request->password;
        $user->setRememberToken(Str::random(60));
        $user->save();

        return redirect()->route('settings')->with('success', 'Your password has been updated successfully.');
    }

    /**
     * Display the edit profile form.
     *
     * @return \Illuminate\View\View
     */
    public function editProfile()
    {
        return view('auth.edit-profile');
    }

    /**
     * Update user profile.
     *
     * @param Request $request The HTTP request containing profile data
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = auth()->user();
        $user->update([
            'name' => $request->name,
        ]);

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }

    /**
     * Create a new user via API.
     * PURPOSE: Exposes user creation to external apps or frontend frameworks.
     *
     * @param Request $request The HTTP request containing user data
     * @return \Illuminate\Http\JsonResponse
     */
    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:user,admin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'actual_password' => $request->password,
            'role' => $request->role,
        ]);

        // Return a JSON response instead of a view (since it's an API route)
        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201); // 201 is the HTTP status code for "Created"
    }
}