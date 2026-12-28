<?php

namespace App\Http\Controllers;

use App\Models\UserVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VerificationNoticeController extends Controller
{
    public function notice(): View|RedirectResponse
    {
        $user = Auth::user();

        // If already verified, go to dashboard
        if ($user->is_verified) {
            return redirect()->route('dashboard');
        }

        $verification = $user->verification;

        return view('auth.verification-notice', compact('user', 'verification'));
    }

    public function resubmit(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:200'],
            'registration_number' => ['required', 'string', 'max:100'],
            'document_type' => ['required', 'string', 'max:100'],
            'verification_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $docPath = $request->hasFile('verification_document')
            ? $request->file('verification_document')->store('verifications', 'public')
            : ($user->verification?->document_path ?? null);

        UserVerification::updateOrCreate(
            ['user_id' => $user->id],
            [
                'organization_name' => $validated['organization_name'],
                'registration_number' => $validated['registration_number'],
                'document_type' => $validated['document_type'],
                'document_path' => $docPath,
                'status' => 'pending',
                'rejection_reason' => null,
                'verified_by' => null,
                'verified_at' => null,
            ]
        );

        return back()->with('success', 'Your verification documents have been resubmitted for admin review.');
    }
}
