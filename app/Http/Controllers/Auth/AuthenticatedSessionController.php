<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the appropriate login view.
     */
    public function create(Request $request): View
    {
        if ($request->is('admin/login')) {
            return view()->exists('admin.auth.login') 
                ? view('admin.auth.login') 
                : view('auth.admin-login');
        }

        if ($request->is('employee/login')) {
            return view('employee.auth.login');
        }

        return view('auth.login');
    }

    /**
     * Handle customer login (WITH 30-DAY PENDING DELETION CHALLENGE).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 🚀 100% ACCURATE FACEBOOK-STYLE PENDING DELETION CHECK
        $trashedUser = User::withTrashed()->where('email', $request->email)->first();

        if ($trashedUser && $trashedUser->trashed()) {
            if (Hash::check($request->password, $trashedUser->password)) {
                
                $daysSinceDeleted = (int) $trashedUser->deleted_at->diffInDays(now());

                if ($daysSinceDeleted <= 30) {
                    // ⏳ WITHIN 30 DAYS: Redirect to Account Deletion Pending Screen (BLOCKED FROM DASHBOARD)
                    $request->session()->put('pending_deletion_user_id', $trashedUser->id);
                    
                    return redirect()->route('account.deletion-pending');
                } else {
                    // ❌ EXPIRED (MORE THAN 30 DAYS): Permanent deletion
                    $trashedUser->forceDelete();

                    return back()
                        ->withInput($request->only('email'))
                        ->withErrors([
                            'email' => 'This account was permanently deleted because the 30-day grace period has expired.',
                        ]);
                }
            }
        }

        $request->authenticate();

        // 2FA CHECK PARA SA CUSTOMER
        if (auth()->user()->two_factor_secret) {
            $userId = auth()->id();
            Auth::guard('web')->logout();
            $request->session()->put('login.id', $userId);
            $request->session()->put('url.intended', '/');
            return redirect('/two-factor-challenge');
        }

        if (in_array(auth()->user()->role, ['admin', 'employee'], true)) {
            Auth::guard('web')->logout();
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'This account is not authorized for the Customer Portal.',
                ]);
        }

        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    /**
     * Show Pending Deletion Challenge View
     */
    public function showDeletionPending(Request $request)
    {
        $userId = $request->session()->get('pending_deletion_user_id');

        if (!$userId) {
            return redirect('/login');
        }

        $user = User::withTrashed()->find($userId);

        if (!$user || !$user->trashed()) {
            return redirect('/login');
        }

        $daysSinceDeleted = (int) $user->deleted_at->diffInDays(now());
        $daysRemaining = max(1, 30 - $daysSinceDeleted);
        $scheduledDate = $user->deleted_at->addDays(30)->format('F d, Y');

        return view('auth.account-deletion-pending', compact('user', 'daysRemaining', 'scheduledDate'));
    }

    /**
     * Cancel Deletion & Reactivate Account
     */
    public function cancelDeletion(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('pending_deletion_user_id');

        if (!$userId) {
            return redirect('/login');
        }

        $user = User::withTrashed()->find($userId);

        if ($user && $user->trashed()) {
            $user->restore(); // ✅ RESTORE ACCOUNT
            Auth::login($user);
            $request->session()->forget('pending_deletion_user_id');
            $request->session()->regenerate();

            return redirect('/')->with('success', 'Account deletion cancelled successfully! Welcome back.');
        }

        return redirect('/login');
    }

    /**
     * Handle admin login.
     */
    public function storeAdmin(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        if (auth()->user()->role !== 'admin') {
            Auth::guard('web')->logout();
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'This account is not authorized for the Admin Portal.',
                ]);
        }

        // 2FA CHECK PARA SA ADMIN
        if (auth()->user()->two_factor_secret) {
            $userId = auth()->id();
            Auth::guard('web')->logout();
            $request->session()->put('login.id', $userId);
            $request->session()->put('url.intended', '/admin/dashboard');
            return redirect('/two-factor-challenge');
        }

        $request->session()->regenerate();
        return redirect('/admin/dashboard');
    }

    /**
     * Handle employee login.
     */
    public function storeEmployee(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        if (auth()->user()->role !== 'employee') {
            Auth::guard('web')->logout();
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'This account is not authorized for the Employee Portal.',
                ]);
        }

        // 2FA CHECK PARA SA EMPLOYEE
        if (auth()->user()->two_factor_secret) {
            $userId = auth()->id();
            Auth::guard('web')->logout();
            $request->session()->put('login.id', $userId);
            $request->session()->put('url.intended', '/employee/dashboard');
            return redirect('/two-factor-challenge');
        }

        $request->session()->regenerate();
        return redirect('/employee/dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $userRole = auth()->user()->role ?? 'customer';

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($userRole === 'admin') {
            return redirect('/admin/login');
        }

        if ($userRole === 'employee') {
            return redirect('/employee/login');
        }

        return redirect('/login');
    }
}