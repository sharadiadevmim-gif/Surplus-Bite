<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use App\Notifications\SurplusBiteNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Feature 15: Filterable directory of all platform users.
     */
    public function index(Request $request): View
    {
        $role = $request->query('role', 'all');
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = User::with(['role', 'verification'])->latest();

        if ($role !== 'all') {
            $query->whereHas('role', fn ($q) => $q->where('slug', $role));
        }

        if (in_array($status, ['active', 'suspended'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $roles = Role::orderBy('id')->get();

        $counts = [
            'all' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
        ];

        return view('admin.users.index', compact('users', 'roles', 'counts', 'role', 'status', 'search'));
    }

    /**
     * Suspend or reactivate a user account with full audit logging.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $admin = Auth::user();

        if ($user->id === $admin->id) {
            return back()->with('error', 'You cannot suspend your own administrator account.');
        }

        $newStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => $newStatus === 'suspended' ? 'user_suspended' : 'user_reactivated',
            'entity_type' => 'user',
            'entity_id' => $user->id,
            'description' => "Administrator '{$admin->name}' changed account status for '{$user->name}' ({$user->email}) to '{$newStatus}'.",
            'ip_address' => request()->ip(),
        ]);

        SurplusBiteNotification::sendSafe($user, new SurplusBiteNotification(
            title: $newStatus === 'suspended' ? 'Account Suspended' : 'Account Reactivated',
            message: $newStatus === 'suspended'
                ? 'Your account has been temporarily suspended by an administrator. Please contact support.'
                : 'Your account has been reactivated. Welcome back to SurplusBite!',
            actionUrl: route('dashboard'),
            icon: $newStatus === 'suspended' ? 'bi-slash-circle-fill' : 'bi-check-circle-fill',
            color: $newStatus === 'suspended' ? 'danger' : 'success',
            category: 'system'
        ));

        return back()->with('success', "Account for '{$user->name}' is now {$newStatus}.");
    }
}
