<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * File: App\Http\Controllers\PlatformController.php
 * Purpose: Manages the platform's user base and role assignments.
 * Use: Allows administrators (specifically super-admins) to view, create, edit, 
 * delete, and change the status of other administrators and regular users.
 */
class PlatformController extends Controller
{
    /**
     * Original index method - shows both admins and users on the same page.
     * Kept for backward compatibility.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Fetch paginated admins (8 per page) with a custom pagination query string 'admins_page'
        $admins = User::query()
            ->where('role', 'admin')
            ->latest()
            ->paginate(8, ['*'], 'admins_page');

        // Fetch paginated users (10 per page) with a custom pagination query string 'users_page'
        $users = User::query()
            ->latest()
            ->paginate(10, ['*'], 'users_page');

        return view('admin.platform-control.index', [
            'admins' => $admins,
            'users' => $users,
            'canManageAdmins' => $this->canManageAdmins(), // Check if current user is a super admin
        ]);
    }

    /**
     * Show only admin users in a dedicated view.
     *
     * @return \Illuminate\View\View
     */
    public function manageAdmins(): View
    {
        $admins = User::query()
            ->where('role', 'admin')
            ->latest()
            ->paginate(10, ['*'], 'admins_page');

        return view('admin.manage-admins.index', [
            'admins' => $admins,
            'canManageAdmins' => $this->canManageAdmins(),
        ]);
    }

    /**
     * Show only normal users (non-admins) in a dedicated view.
     *
     * @return \Illuminate\View\View
     */
    public function manageUsers(): View
    {
        $users = User::query()
            ->where('role', 'user')
            ->latest()
            ->paginate(10, ['*'], 'users_page');

        return view('admin.manage-users.index', [
            'users' => $users,
            'canManageAdmins' => $this->canManageAdmins(),
        ]);
    }

    /**
     * Show form to create a new admin manually.
     *
     * @return \Illuminate\View\View
     */
    public function createAdmin(): View
    {
        // Security gate: Only super admins can access the admin creation form
        if (!$this->canManageAdmins()) {
            abort(403, 'You do not have permission to create admins.');
        }

        return view('admin.manage-admins.create');
    }

    /**
     * Store a newly created admin in the database.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function storeAdmin(Request $request): RedirectResponse
    {
        // Security gate: Double-check permission before processing form submission
        if (!$this->canManageAdmins()) {
            abort(403, 'You do not have permission to create admins.');
        }

        // Validate incoming data, ensuring email is unique and passwords match
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required'],
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
            'email.unique' => 'An account with this email already exists.',
        ]);

        // Create the admin user, hashing the password securely
        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'admin',
            'status' => 'active',
        ]);

        return redirect()
            ->route('admin.manage-admins.index')
            ->with('success', "Admin '{$admin->name}' created successfully.");
    }

    /**
     * Show the form to edit an existing user's profile/role.
     *
     * @param User $user Route model bound user
     * @return \Illuminate\View\View
     */
    public function edit(User $user): View
    {
        // Ensure standard admins cannot edit other admins (only super admins can)
        $this->authorizeUserEdit($user);

        return view('admin.platform-control.edit', [
            'targetUser' => $user,
            'canManageAdmins' => $this->canManageAdmins(),
        ]);
    }

    /**
     * Update an existing user's details.
     *
     * @param Request $request
     * @param User $user
     * @return RedirectResponse
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        // Ensure standard admins cannot update other admins
        $this->authorizeUserEdit($user);

        // Validate data, allowing the user to keep their current email (ignoring their own ID for uniqueness)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:user,admin'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        // Security check: Prevent standard admins from elevating a normal user to admin status
        if ($validated['role'] === 'admin' && ! $this->canManageAdmins()) {
            abort(403, 'Only super admin can assign admin role.');
        }

        // Safety check: Prevent a user from accidentally locking themselves out of the system
        if ((int) auth()->id() === (int) $user->id && $validated['status'] === 'inactive') {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        // Apply changes
        $user->update($validated);

        // Smart redirect: send the admin back to the appropriate list based on the user's role
        $redirectRoute = $user->role === 'admin' 
            ? 'admin.manage-admins.index' 
            : 'admin.manage-users.index';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Account updated successfully.');
    }

    /**
     * Delete a user from the platform.
     *
     * @param User $user
     * @return RedirectResponse
     */
    public function destroy(User $user): RedirectResponse
    {
        // Ensure standard admins cannot delete other admins
        $this->authorizeUserDelete($user);

        // Safety check: Prevent an admin from deleting their own active session/account
        if ((int) auth()->id() === (int) $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.platform-control.index')
            ->with('success', 'Account deleted successfully.');
    }

    /**
     * Quickly toggle a user's status between 'active' and 'inactive'.
     *
     * @param User $user
     * @return RedirectResponse
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        // Safety check: Prevent self-deactivation
        if ((int) auth()->id() === (int) $user->id) {
            return back()->with('error', 'You cannot change your own status.');
        }

        // Security check: Only super admins can disable/enable other admins
        if ($user->role === 'admin' && ! $this->canManageAdmins()) {
            abort(403, 'Only super admin can manage admins.');
        }

        // Determine the opposite of the current status using a ternary operator
        $nextStatus = ($user->status ?? 'active') === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $nextStatus]);

        return redirect()
            ->route('admin.platform-control.index')
            ->with('success', 'User status updated successfully.');
    }

    /**
     * Helper to verify if the current user is allowed to edit the target user.
     * Standard admins cannot edit super admins or other admins.
     *
     * @param User $user The user being edited
     * @return void
     */
    private function authorizeUserEdit(User $user): void
    {
        if ($user->role === 'admin' && ! $this->canManageAdmins()) {
            abort(403, 'Only super admin can manage admins.');
        }
    }

    /**
     * Helper to verify if the current user is allowed to delete the target user.
     *
     * @param User $user The user being deleted
     * @return void
     */
    private function authorizeUserDelete(User $user): void
    {
        if ($user->role === 'admin' && ! $this->canManageAdmins()) {
            abort(403, 'Only super admin can manage admins.');
        }
    }

    /**
     * Core authorization logic defining who is a "Super Admin".
     * Checks if the currently authenticated user's email exists in the platform config.
     *
     * @return bool
     */
    private function canManageAdmins(): bool
    {
        $currentUser = auth()->user();

        // Must be logged in and must be at least an admin
        if (! $currentUser || $currentUser->role !== 'admin') {
            return false;
        }

        // Fetch the list of super admin emails from config/platform.php
        $superAdminEmails = config('platform.super_admin_emails', []);

        // If the array is empty, the system defaults to allowing all admins full access
        if (empty($superAdminEmails)) {
            return true;
        }

        // Compare the logged-in user's email against the whitelist
        return in_array(strtolower($currentUser->email), $superAdminEmails, true);
    }
}