<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            // Check if user is admin
            if ($request->user()->email === 'admin@vampior.com') {
                return redirect('/admin/dashboard');
            }
            return redirect('/tickets');
        }

        return view('auth.verify-email');
    }
}
