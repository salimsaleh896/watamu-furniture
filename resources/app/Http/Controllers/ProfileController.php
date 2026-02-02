<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User; // Added this to ensure User model is recognized

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // 1. Identify who is being deleted and who is clicking the button
        $userToBeDeleted = $request->user();
        $currentUser = auth()->user();

        /**
         * 2. THE MASTER LOCK
         * IMPORTANT: Change 'your-email@gmail.com' to your actual login email.
         */
        $superAdminEmail = 'salimsaleh896@gmail.com';

        // 3. If the account being deleted is yours, and the person logged in is NOT you... BLOCK IT.
        if ($userToBeDeleted->email === $superAdminEmail && $currentUser->email !== $superAdminEmail) {
            return back()->with('error', 'Unauthorized: You do not have permission to delete the owner account.');
        }

        // 4. Laravel Breeze standard security check (Password verification)
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
