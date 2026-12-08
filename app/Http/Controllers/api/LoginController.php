<?php

namespace App\Http\Controllers\api;

use App\Exceptions\TenantResolutionException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Tenancy\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'nullable|string',
            'email'    => 'nullable|string',
            'password' => 'required|string',
        ]);

        $loginIdentifier = trim((string)($request->input('username') ?? $request->input('email') ?? ''));
        if ($loginIdentifier === '') {
            return response()->json([
                'status' => false,
                'error'  => 'Username or Email is required.'
            ], 422);
        }

        // 1. Re-check the tenant with admin-products if tenancy is enabled
        if ($tenantDeny = $this->ensureTenantAllowsLogin($request)) {
            return $tenantDeny;
        }

        $key = 'login-attempts-' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'status' => false,
                'error' => 'Too many login attempts. Please try again after 10 minutes.'
            ], 429);
        }

        $authResult = $this->authenticateByEmailPassword(
            $loginIdentifier,
            $request->password
        );

        if ($authResult['error']) {
            RateLimiter::hit($key, 600);
            $statusCode = $authResult['error'] === 'Wrong Login credentials entered.' ? 401 : 403;

            return response()->json([
                'status' => false,
                'error'  => $authResult['error'],
            ], $statusCode);
        }

        RateLimiter::clear($key); // reset after success    
        $user = $authResult['user'];

        // Plan expiry validation for Admin / non-staff
        if (strtolower((string) $user->role) !== 'staff') {
            $planCheck = $user->checkPlanExpiryStatus();
            if (($planCheck['status'] ?? '') === 'expired') {
                $plan = method_exists($user, 'getActivePlan') ? $user->getActivePlan() : null;
                if (! $plan) {
                    $plan = \App\Models\Plan::where('is_active', 1)->latest('id')->first();
                }
                $adminService = app(\App\Services\AdminProductService::class);
                $planDetails = $adminService->getPlanDetails($user->email, $request->getHost());
                $creds = $adminService->getRazorpayCredentials($user->email);

                $renewalSchedule = null;
                if ($plan && class_exists(\App\Services\BillingAnchorService::class)) {
                    try {
                        $renewalSchedule = app(\App\Services\BillingAnchorService::class)->calculateRenewalSchedule($plan);
                    } catch (\Throwable) {}
                }

                $totalCycles = (int) ($renewalSchedule['total_cycles'] ?? 1);
                $unitPrice = (float) ($renewalSchedule['unit_renewal_price'] ?? ($plan?->renewal_price ?: ($planDetails['renewal_amount'] ?: ($plan?->total_amount ?: 200.00))));
                $totalRenewalAmount = (float) ($renewalSchedule['total_renewal_amount'] ?? ($renewalSchedule['expected_base_amount'] ?? ($unitPrice * max(1, $totalCycles))));
                if (is_array($renewalSchedule)) {
                    $renewalSchedule['unit_renewal_price'] = $unitPrice;
                    $renewalSchedule['total_renewal_amount'] = $totalRenewalAmount;
                }

                if ($request->hasSession()) {
                    $request->session()->put('renewal_login', $user->email ?: $loginIdentifier);
                }

                return response()->json([
                    'status'           => false,
                    'is_expired'       => true,
                    'error'            => $planCheck['message'],
                    'plan_name'        => $plan?->name ?? ($planDetails['plan_name'] ?? 'Active Plan'),
                    'end_date'         => $planCheck['end_date'] ?? ($planDetails['expiry_date'] ?? 'N/A'),
                    'expiry_date'      => $planCheck['end_date'] ?? ($planDetails['expiry_date'] ?? 'N/A'),
                    'renewal_price'    => $unitPrice,
                    'renewal_amount'   => $totalRenewalAmount > 0 ? $totalRenewalAmount : $unitPrice,
                    'billing_cycle'    => $planDetails['billing_cycle'] ?? ($plan?->duration ?? 'Monthly'),
                    'razorpay_key_id'  => $creds['key_id'] ?? '',
                    'user_email'       => $user->email,
                    'user_name'        => $user->name,
                    'user_mobile'      => $user->mobile ?? ($user->phone ?? '9824734531'),
                    'username'         => $user->username ?? $loginIdentifier,
                    'renewal_schedule' => $renewalSchedule,
                ], 403);
            }
            if (($planCheck['status'] ?? '') === 'warning' && $request->hasSession()) {
                $request->session()->flash('plan_expiry_warning', $planCheck['message']);
            }
        }

        if ($request->hasSession()) {
            $tenancy = app(TenantManager::class);
            if ($tenancy->enabled() && $tenancy->current()) {
                $request->session()->put('tenant_id', $tenancy->current()['id']);
                $request->session()->put('tenant', $tenancy->current());
            }
            Auth::login($user);
            $request->session()->put('showTodayAlertsModal', $user->role === 'admin');

            // Ensure local plans table has the purchased plan if it is empty
            try {
                if (\App\Models\Plan::count() === 0 && class_exists(\App\Services\AdminProductService::class)) {
                    $pd = app(\App\Services\AdminProductService::class)->getPlanDetails($user->email, $request->getHost());
                    $sub = $pd['current_subscription'] ?? [];
                    if (!empty($pd['plan_name']) || !empty($sub['plan_name'])) {
                        $startDate = !empty($sub['start_date']) ? Carbon::parse($sub['start_date'])->toDateString() : Carbon::today()->toDateString();
                        $endDate = !empty($pd['expiry_date']) && $pd['expiry_date'] !== 'N/A'
                            ? Carbon::parse($pd['expiry_date'])->toDateString()
                            : (!empty($sub['end_date']) ? Carbon::parse($sub['end_date'])->toDateString() : Carbon::today()->addMonth()->toDateString());
                        $basePrice = (float) ($sub['base_amount'] ?? ($pd['amount'] ?? 0));
                        $renewalPrice = (float) ($pd['renewal_amount'] ?? $basePrice);
                        $totalPrice = (float) ($sub['total_amount'] ?? ($pd['amount'] ?? $basePrice));
                        $isGst = !empty($sub['is_gst']) ? 1 : 0;
                        $gstRate = (float) ($sub['gst_rate'] ?? ($isGst ? 18 : 0));
                        $newPlanData = [
                            'name'               => $pd['plan_name'] ?? ($sub['plan_name'] ?? 'Standard Plan'),
                            'price'              => $basePrice,
                            'final_price'        => $basePrice,
                            'base_amount'        => $basePrice,
                            'total_amount'       => $totalPrice,
                            'total_price'        => $totalPrice,
                            'renewal_price'      => $renewalPrice,
                            'discount_percent'   => 0,
                            'billing_anchor_day' => (int) ($sub['billing_anchor_day'] ?? Carbon::parse($startDate)->day),
                            'start_date'         => $startDate,
                            'end_date'           => $endDate,
                            'subtitle'           => 'Purchased by ' . ($user->name ?? 'Client'),
                            'is_gst'             => $isGst,
                            'gst_rate'           => $gstRate,
                            'gst_percentage'     => $gstRate,
                            'is_active'          => 1,
                            'duration'           => str_contains(strtolower((string) ($pd['billing_cycle'] ?? 'month')), 'year') ? 'year' : 'month',
                            'sub_branch_id'      => $user->branch_id ?? 1,
                        ];
                        $planCols = \Illuminate\Support\Facades\Schema::getColumnListing('plans');
                        if (!empty($planCols)) {
                            $newPlanData = array_intersect_key($newPlanData, array_flip($planCols));
                        }
                        $createdPlan = \App\Models\Plan::create($newPlanData);
                        if ($createdPlan && empty($user->plan_id)) {
                            $user->update(['plan_id' => $createdPlan->id]);
                        }
                    }
                }
            } catch (\Throwable) {}

            // If sub-admin or staff with branch_id, initialize selectedSubAdminId
            if (in_array(strtolower($user->role), ['sub-admin', 'subadmin'])) {
                $request->session()->put('selectedSubAdminId', $user->id);
            } elseif (in_array(strtolower($user->role), ['staff', 'hr']) && !empty($user->branch_id)) {
                $request->session()->put('selectedSubAdminId', $user->branch_id);
            }
            $request->session()->save();
        }

        // Create personal access token for Passport
        $token = null;
        try {
            $token = $user->createToken('LaravelPassportToken')->accessToken;
        } catch (\Throwable) {
            // Token generation fallback
        }

        // Decide redirect based on role and permissions
        $redirect = route('auth.dashboard'); // default
        if (strtolower($user->role) === 'staff') {
            if (!app('hasPermission')(7, 'view')) {
                $redirect = route('auth.staff-dashboard');
            }
        }

        return response()->json([
            'status' => true,
            'token' => $token,
            'user' => $user,
            'redirect' => $redirect,
            'showAppointments' => (strtolower($user->role) !== 'staff'),
        ], 200);
    }

    /**
     * Authenticate by username/email/password, preferring the newest active account when
     * duplicate records exist (e.g. after a soft-deleted staff record).
     */
    protected function authenticateByEmailPassword(string $login, string $password): array
    {
        $cleanLogin = strtolower(trim($login));
        $candidates = collect();

        try {
            $candidates = User::where(function ($q) use ($cleanLogin) {
                $q->whereRaw('LOWER(TRIM(username)) = ?', [$cleanLogin])
                  ->orWhereRaw('LOWER(TRIM(email)) = ?', [$cleanLogin]);
                if (!str_contains($cleanLogin, '_')) {
                    $q->orWhereRaw('LOWER(TRIM(username)) LIKE ?', ['%_' . $cleanLogin]);
                }
            })->orderByDesc('id')->get();
        } catch (\Throwable) {
            try {
                $candidates = User::whereRaw('LOWER(TRIM(email)) = ?', [$cleanLogin])
                    ->orderByDesc('id')->get();
            } catch (\Throwable) {}
        }

        $inactiveMatch = null;

        foreach ($candidates as $candidate) {
            $matched = Hash::check($password, $candidate->password);
            if (! $matched && $candidate->password === $password) {
                $matched = true;
                $candidate->password = Hash::make($password);
                $candidate->save();
            }

            if (! $matched) {
                continue;
            }

            if ($this->isAccountActive($candidate)) {
                return ['user' => $candidate, 'error' => null];
            }

            $inactiveMatch = $candidate;
        }

        if ($inactiveMatch) {
            return [
                'user'  => null,
                'error' => 'Your account is inactive , Please contact admin',
            ];
        }

        return ['user' => null, 'error' => 'Wrong Login credentials entered.'];
    }

    protected function isAccountActive(User $user): bool
    {
        return (int) ($user->isDeleted ?? 0) !== 1
            && (int) ($user->status ?? 1) !== 0;
    }

    /**
     * Re-checks the client with admin-products (bypassing the lookup cache) so
     * a suspension, expiry or product change applies on the very next login.
     * If request host is central, resolves by user email.
     */
    protected function ensureTenantAllowsLogin(Request $request): ?\Illuminate\Http\JsonResponse
    {
        $tenancy = app(TenantManager::class);
        if (! $tenancy->enabled()) {
            return null;
        }

        $login = trim((string)($request->input('username') ?? $request->input('email') ?? ''));

        $buildTenantErrorResponse = function (TenantResolutionException $ex) use ($request, $login) {
            $ctx = $ex->context ?? [];
            $isExpired = in_array(strtoupper((string) $ex->reason), ['EXPIRED', 'INACTIVE'], true)
                || str_contains(strtolower($ex->getMessage()), 'expired');

            $resolvedTenant = null;
            $resolvedUser = null;
            $creds = ['key_id' => ''];

            if ($isExpired) {
                try {
                    $adminService = app(\App\Services\AdminProductService::class);
                    $resolvedTenant = $adminService->resolveTenantForRenewal($login, $request->getHost());
                    $resolvedUser = $adminService->findUserByLogin($login ?: ($resolvedTenant['email'] ?? null));
                    $creds = $adminService->getRazorpayCredentials($resolvedUser?->email ?: ($resolvedTenant['email'] ?? null));
                    if ($request->hasSession()) {
                        $request->session()->put('renewal_login', $login ?: ($resolvedTenant['email'] ?? ''));
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Expired tenant enrichment failed: ' . $e->getMessage());
                }
            }

            $rawDate = $ctx['end_date'] ?? ($ctx['expiry_date'] ?? ($resolvedTenant['expiry_date'] ?? null));
            $formattedDate = $rawDate;
            if ($rawDate && $rawDate !== 'N/A') {
                try {
                    $formattedDate = Carbon::parse($rawDate)->format('d-m-Y');
                } catch (\Throwable) {}
            }

            $renewalSchedule = null;
            $localPlan = null;
            if ($isExpired && class_exists(\App\Services\BillingAnchorService::class)) {
                try {
                    $ctxPrice = (float) (
                        $ctx['renewal_price']
                        ?? ($ctx['renewal_amount']
                        ?? ($ctx['unit_renewal_price']
                        ?? ($resolvedTenant['renewal_amount']
                        ?? ($ctx['amount']
                        ?? ($ctx['plan_price'] ?? ($resolvedTenant['amount'] ?? 0))))))
                    );
                    $localPlan = \App\Models\Plan::latest('id')->first();
                    $effectiveEndDate = ($rawDate && $rawDate !== 'N/A') ? $rawDate : ($localPlan?->end_date);
                    $tempPlan = new \App\Models\Plan([
                        'name'               => $ctx['plan_name'] ?? ($resolvedTenant['plan_name'] ?? ($localPlan?->name ?? 'Starter')),
                        'end_date'           => $effectiveEndDate,
                        'start_date'         => $ctx['start_date'] ?? ($resolvedTenant['start_date'] ?? ($localPlan?->start_date)),
                        'duration'           => $ctx['duration'] ?? ($ctx['billing_cycle'] ?? ($resolvedTenant['billing_cycle'] ?? ($localPlan?->duration ?? 'month'))),
                        'renewal_price'      => $ctxPrice > 0 ? $ctxPrice : ($localPlan?->renewal_price ?? 0),
                        'base_amount'        => $localPlan?->base_amount ?? 0,
                        'price'              => (float) ($ctx['amount'] ?? ($resolvedTenant['amount'] ?? ($localPlan?->price ?? 0))),
                        'total_amount'       => (float) ($ctx['total_amount'] ?? ($resolvedTenant['total_amount'] ?? ($localPlan?->total_amount ?? 0))),
                        'is_gst'             => $ctx['is_gst'] ?? ($resolvedTenant['is_gst'] ?? ($localPlan?->is_gst ?? false)),
                        'gst_rate'           => $ctx['gst_rate'] ?? ($resolvedTenant['gst_rate'] ?? ($localPlan?->gst_rate ?? null)),
                        'gst_percentage'     => $ctx['gst_percentage'] ?? ($resolvedTenant['gst_percentage'] ?? ($localPlan?->gst_percentage ?? null)),
                        'billing_anchor_day' => $ctx['billing_anchor_day'] ?? ($resolvedTenant['billing_anchor_day'] ?? ($effectiveEndDate ? Carbon::parse($effectiveEndDate)->day : ($localPlan?->billing_anchor_day))),
                    ]);
                    $renewalSchedule = app(\App\Services\BillingAnchorService::class)->calculateRenewalSchedule($tempPlan);
                    $totalCycles = (int) ($renewalSchedule['total_cycles'] ?? 1);
                    $unitPrice = (float) ($renewalSchedule['unit_renewal_price'] ?? 0);
                    $renewalSchedule['total_renewal_amount'] = (float) ($renewalSchedule['total_renewal_amount'] ?? ($renewalSchedule['expected_base_amount'] ?? ($unitPrice * max(1, $totalCycles))));
                } catch (\Throwable) {}
            }

            $planName = $ctx['plan_name'] ?? ($resolvedTenant['plan_name'] ?? ($localPlan?->name ?? 'Starter'));
            $renewalAmount = (float) ($renewalSchedule['total_renewal_amount'] ?? ($ctx['renewal_amount'] ?? ($resolvedTenant['renewal_amount'] ?? ($localPlan?->renewal_price ?? 0))));
            $billingCycle = $ctx['billing_cycle'] ?? ($resolvedTenant['billing_cycle'] ?? ($localPlan?->duration ?? 'Monthly'));

            return response()->json([
                'status'           => false,
                'is_expired'       => $isExpired,
                'tenant_error'     => $ex->reason,
                'error'            => $ex->getMessage(),
                'plan_name'        => $planName,
                'end_date'         => $formattedDate ?: 'N/A',
                'expiry_date'      => $formattedDate ?: 'N/A',
                'renewal_amount'   => $renewalAmount,
                'billing_cycle'    => $billingCycle,
                'razorpay_key_id'  => $creds['key_id'] ?? '',
                'user_email'       => $resolvedUser?->email ?? ($resolvedTenant['email'] ?? ''),
                'user_name'        => $resolvedUser?->name ?? ($resolvedTenant['client_name'] ?? ''),
                'user_mobile'      => $resolvedUser?->mobile ?? ($resolvedUser?->phone ?? ($resolvedTenant['mobile'] ?? '9824734531')),
                'username'         => $resolvedUser?->username ?? $login,
                'renewal_schedule' => $renewalSchedule,
            ], in_array($ex->status, [403, 404, 409, 503], true) ? $ex->status : 403);
        };

        // Check if this login belongs to a local staff member
        $localUser = null;
        try {
            $clean = strtolower(trim($login));
            $localUser = User::where(function ($q) use ($clean) {
                $q->whereRaw('LOWER(TRIM(username)) = ?', [$clean])
                  ->orWhereRaw('LOWER(TRIM(email)) = ?', [$clean]);
            })->where('isDeleted', 0)->first();
        } catch (\Throwable) {
            try {
                $clean = strtolower(trim($login));
                $localUser = User::whereRaw('LOWER(TRIM(email)) = ?', [$clean])
                    ->where('isDeleted', 0)->first();
            } catch (\Throwable) {}
        }

        if ($localUser && in_array(strtolower($localUser->role ?? ''), ['staff', 'hr'])) {
            // Find parent admin to verify tenant plan status if possible
            $parentAdmin = null;
            try {
                $parentAdmin = User::where('id', $localUser->branch_id)->where('isDeleted', 0)->first()
                    ?? User::whereIn('role', ['admin', 'sub-admin'])->where('isDeleted', 0)->first();
            } catch (\Throwable) {}

            $candidates = array_filter([
                $parentAdmin?->email,
                $parentAdmin?->username,
                $request->getHost(),
            ]);

            foreach ($candidates as $candidate) {
                try {
                    $tenant = (str_contains($candidate, '.') && !str_contains($candidate, '@'))
                        ? $tenancy->resolveByHost($candidate, true)
                        : $tenancy->resolveByEmail($candidate, true);
                    if ($tenant && $request->hasSession()) {
                        $request->session()->put('tenant_id', $tenant['id']);
                        $request->session()->put('tenant', $tenant);
                    }
                    return null;
                } catch (TenantResolutionException $te) {
                    if (in_array(strtoupper((string) $te->reason), ['EXPIRED', 'INACTIVE', 'SUSPENDED'], true)) {
                        return $buildTenantErrorResponse($te);
                    }
                } catch (\Throwable) {}
            }

            // Local staff is valid, allow login to proceed
            return null;
        }

        // On central host (localhost, 127.0.0.1, etc.), identify tenant directly by user credentials
        if (\App\Http\Middleware\IdentifyTenant::isCentralHost($request->getHost())) {
            if (!empty($login)) {
                try {
                    $tenant = $tenancy->resolveByEmail($login, true);
                    if ($request->hasSession()) {
                        $request->session()->put('tenant_id', $tenant['id']);
                        $request->session()->put('tenant', $tenant);
                    }
                    return null;
                } catch (TenantResolutionException $userTenantError) {
                    return $buildTenantErrorResponse($userTenantError);
                }
            }
            return null;
        }

        try {
            // Check if request host matches a specific tenant subdomain
            $tenancy->resolveByHost($request->getHost(), true);
            return null;
        } catch (TenantResolutionException $e) {
            if (!empty($login)) {
                try {
                    $tenant = $tenancy->resolveByEmail($login, true);
                    if ($request->hasSession()) {
                        $request->session()->put('tenant_id', $tenant['id']);
                        $request->session()->put('tenant', $tenant);
                    }
                    return null;
                } catch (TenantResolutionException $userTenantError) {
                    return $buildTenantErrorResponse($userTenantError);
                }
            }

            return $buildTenantErrorResponse($e);
        }
    }

    // Logout User
    public function logout(Request $request)
    {
        if ($request->hasSession()) {
            $request->session()->forget(['tenant_id', 'tenant']);
        }
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function logoutapi(Request $request)
    {
        if ($request->user() && $request->user()->token()) {
            $request->user()->token()->revoke();
        }
        return response()->json(['status' => true, 'message' => 'Logout Successfully'], 200);
    }
}
