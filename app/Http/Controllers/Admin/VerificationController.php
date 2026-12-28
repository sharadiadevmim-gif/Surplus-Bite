<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectVerificationRequest;
use App\Models\UserVerification;
use App\Services\VerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __construct(
        protected VerificationService $verificationService
    ) {}

    /**
     * Display a listing of partner verification applications.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $search = $request->query('search');

        $query = UserVerification::with(['user.role', 'verifier'])
            ->latest();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('organization_name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $verifications = $query->paginate(10)->withQueryString();

        $counts = [
            'pending' => UserVerification::where('status', 'pending')->count(),
            'approved' => UserVerification::where('status', 'approved')->count(),
            'rejected' => UserVerification::where('status', 'rejected')->count(),
            'all' => UserVerification::count(),
        ];

        return view('admin.verifications.index', compact('verifications', 'counts', 'status', 'search'));
    }

    /**
     * Show detailed partner dossier.
     */
    public function show(UserVerification $verification): View
    {
        $verification->load(['user.role', 'verifier']);
        return view('admin.verifications.show', compact('verification'));
    }

    /**
     * Confirm / Approve partner account.
     */
    public function approve(Request $request, UserVerification $verification): RedirectResponse
    {
        $admin = Auth::user();
        $this->verificationService->approve($verification, $admin);

        return back()->with('success', "Account for '{$verification->organization_name}' has been verified and confirmed successfully!");
    }

    /**
     * Reject partner account application.
     */
    public function reject(RejectVerificationRequest $request, UserVerification $verification): RedirectResponse
    {
        $admin = Auth::user();
        $reason = $request->validated()['rejection_reason'];

        $this->verificationService->reject($verification, $admin, $reason);

        return back()->with('success', "Verification for '{$verification->organization_name}' was rejected. The partner has been notified.");
    }
}
