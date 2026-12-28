<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\UserVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show registration form with roles.
     */
    public function showRegistrationForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return LoginController::redirectBasedOnRole(Auth::user());
        }

        // Only allow registering as Donor, NGO, or Volunteer (Admins created via seeders/CLI)
        $roles = Role::whereIn('slug', [Role::DONOR, Role::NGO, Role::VOLUNTEER])->get();

        return view('auth.register', compact('roles'));
    }

    /**
     * Handle registration using Form Request validation.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = Role::where('slug', $validated['role_slug'])->firstOrFail();

        $user = DB::transaction(function () use ($validated, $role, $request) {
            $user = User::create([
                'role_id' => $role->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'status' => 'active',
            ]);

            // If Donor or NGO, create the initial pending verification record (Feature 2)
            if (in_array($role->slug, [Role::DONOR, Role::NGO], true)) {
                UserVerification::create([
                    'user_id' => $user->id,
                    'organization_name' => $validated['organization_name'] ?? $user->name,
                    'registration_number' => $validated['registration_number'] ?? 'PENDING',
                    'document_type' => $validated['document_type'] ?? 'Trade / Business License',
                    'document_path' => 'verifications/pending_submission.pdf',
                    'status' => 'pending',
                ]);
            }

            return $user;
        });

        Auth::login($user);

        return LoginController::redirectBasedOnRole($user)
            ->with('success', 'Account registered successfully! Welcome to SurplusBite.');
    }
}
