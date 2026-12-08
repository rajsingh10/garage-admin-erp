<?php

namespace App\Services;

use App\Http\Middleware\IdentifyTenant;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Tenancy\TenantManager;
use Carbon\Carbon;
use Illuminate\Cache\FileStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AdminProductService
{
    protected static ?array $cachedHelplineSettings = null;
    private ?array $helplineMemo = null;
    /**
     * Resolve and activate the tenant context for unauthenticated login/renewal flows.
     */
    public function resolveTenantForRenewal(?string $login = null, ?string $domain = null): ?array
    {
        $tenancy = app(TenantManager::class);
        if (!$tenancy->enabled()) {
            return null;
        }

        if ($current = $tenancy->current()) {
            return $current;
        }

        $cleanLogin = strtolower(trim((string) $login));
        $strippedLogin = str_replace(['_', '-', ' '], '', $cleanLogin);
        $cleanDomain = $domain ? $this->normalizeDomain($domain) : '';
        $isCentralHost = $domain ? IdentifyTenant::isCentralHost($domain) : false;

        try {
            $tenants = $tenancy->all();
        } catch (\Throwable $e) {
            Log::warning('AdminProductService resolveTenantForRenewal tenant list error: ' . $e->getMessage());
            $tenants = [];
        }

        $matched = null;

        // 1. If on a tenant subdomain, match by domain first
        if (!$isCentralHost && $cleanDomain !== '') {
            foreach ($tenants as $tenant) {
                $tDomain = $this->normalizeDomain((string) ($tenant['domain'] ?? ''));
                if ($tDomain !== '' && ($tDomain === $cleanDomain || str_contains($tDomain, $cleanDomain))) {
                    $matched = $tenant;
                    break;
                }
            }
        }

        // 2. Match by login identifier (email, username, client_name, brand_name)
        if (!$matched && $cleanLogin !== '') {
            foreach ($tenants as $tenant) {
                $candidates = [
                    strtolower(trim((string) ($tenant['email'] ?? ''))),
                    strtolower(trim((string) ($tenant['username'] ?? ''))),
                    strtolower(trim((string) ($tenant['client_name'] ?? ''))),
                    strtolower(trim((string) ($tenant['brand_name'] ?? ''))),
                ];
                foreach ($candidates as $cand) {
                    if ($cand === '') {
                        continue;
                    }
                    $strippedCand = str_replace(['_', '-', ' '], '', $cand);
                    if ($cand === $cleanLogin || ($strippedLogin !== '' && $strippedCand === $strippedLogin)) {
                        $matched = $tenant;
                        break 2;
                    }
                }
            }
        }

        // 3. Fallback: check users table inside each candidate tenant DB (e.g. staff or custom username)
        if (!$matched && $cleanLogin !== '') {
            foreach ($tenants as $tenant) {
                if ($this->userExistsInTenantDb($tenant['db'] ?? [], $cleanLogin)) {
                    $matched = $tenant;
                    break;
                }
            }
        }

        if ($matched) {
            try {
                $tenancy->activate($matched);
            } catch (\Throwable $e) {
                Log::warning('AdminProductService activate tenant error: ' . $e->getMessage());
            }
            return $matched;
        }

        return null;
    }

    /**
     * Check whether a login identifier (username or email) exists in a tenant's users table.
     */
    private function userExistsInTenantDb(array $db, string $cleanLogin): bool
    {
        $dbName = $db['database'] ?? '';
        if ($dbName === '' || $cleanLogin === '') {
            return false;
        }

        $host = $db['host'] ?? '127.0.0.1';
        if (PHP_OS_FAMILY !== 'Windows' && in_array($host, ['127.0.0.1', 'localhost', ''], true)) {
            $host = 'localhost';
        }
        $port = (int) ($db['port'] ?? 3306);
        $user = $db['username'] ?? '';
        $pass = (string) ($db['password'] ?? '');

        $tryConnect = static function (string $u, string $p) use ($host, $port, $dbName): ?\PDO {
            try {
                return new \PDO("mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4", $u, $p, [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_SILENT,
                    \PDO::ATTR_TIMEOUT => 2,
                ]);
            } catch (\Throwable) {
                return null;
            }
        };

        $pdo = $user !== '' ? $tryConnect($user, $pass) : null;
        if (!$pdo && app()->environment('local')) {
            $conn = config('database.default');
            $pdo = $tryConnect(
                (string) (config("database.connections.{$conn}.username") ?: 'root'),
                (string) (config("database.connections.{$conn}.password") ?? '')
            );
        }

        if (!$pdo) {
            return false;
        }

        foreach (['users', 'user'] as $tbl) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM `{$tbl}` WHERE (LOWER(TRIM(email)) = ? OR LOWER(TRIM(username)) = ?) LIMIT 1");
                $stmt->execute([$cleanLogin, $cleanLogin]);
                if ($stmt->fetch()) {
                    return true;
                }
            } catch (\Throwable) {
            }
        }

        return false;
    }

    /**
     * Find a user in the active database by email or username (falling back to primary admin).
     */
    public function findUserByLogin(?string $identifier = null): ?User
    {
        if (auth()->check()) {
            return auth()->user();
        }

        $cleanLogin = strtolower(trim((string) $identifier));
        if ($cleanLogin !== '') {
            $hasUsername = Schema::hasColumn('users', 'username');
            $user = User::where(function ($q) use ($cleanLogin, $hasUsername) {
                $q->whereRaw('LOWER(TRIM(email)) = ?', [$cleanLogin]);
                if ($hasUsername) {
                    $q->orWhereRaw('LOWER(TRIM(username)) = ?', [$cleanLogin]);
                    if (!str_contains($cleanLogin, '_')) {
                        $q->orWhereRaw('LOWER(TRIM(username)) LIKE ?', ['%_' . $cleanLogin]);
                    }
                }
            })->orderByDesc('id')->first();

            if ($user) {
                return $user;
            }
        }

        return User::where('role', 'admin')->orderBy('id')->first() ?: User::orderBy('id')->first();
    }

    /**
     * Get Razorpay credentials dynamically from Central Admin (or fallback).
     */
    public function getRazorpayCredentials(?string $userEmail = null): array
    {
        $keyId = null;
        $keySecret = null;
        $mode = 'live';
        $isActive = true;

        // 0. Check dynamic API keys configured on tenant
        if (function_exists('tenant_api_key')) {
            $tenantKey = tenant_api_key('RAZORPAY_KEY_ID') ?: tenant_api_key('RAZORPAY');
            if (!empty($tenantKey)) {
                $keyId = $tenantKey;
                $keySecret = tenant_api_key('RAZORPAY_KEY_SECRET') ?: tenant_api_key('RAZORPAY_SECRET');
            }
        }

        // 1. Direct query on central admin_erp DB if accessible
        try {
            if ($this->isAdminDbConnected()) {
                $settings = DB::connection('admin_erp')->table('settings')->pluck('value', 'key')->toArray();

                $mode = strtolower(trim((string) ($settings['razorpay_mode'] ?? '')));
                if ($mode === '' && !empty($settings['gateway_environment'])) {
                    $mode = str_contains(strtolower((string) $settings['gateway_environment']), 'test') ? 'test' : 'live';
                }
                $mode = ($mode === 'test') ? 'test' : 'live';

                if ($mode === 'test') {
                    $keyId = trim((string) ($settings['test_key_id'] ?? ($settings['key_id'] ?? '')));
                    $keySecret = trim((string) ($settings['test_key_secret'] ?? ($settings['key_secret'] ?? '')));
                } else {
                    $keyId = trim((string) ($settings['live_key_id'] ?? ($settings['key_id'] ?? '')));
                    $keySecret = trim((string) ($settings['live_key_secret'] ?? ($settings['key_secret'] ?? '')));
                }

                $statusVal = strtolower(trim((string) ($settings['status'] ?? ($settings['razorpay_active'] ?? 'active'))));
                $isActive = !in_array($statusVal, ['inactive', '0', 'false', 'disabled'], true);
            }
        } catch (\Throwable $e) {
            Log::warning('AdminProductService DB error for settings: ' . $e->getMessage());
        }

        // 2. HTTP API if not resolved
        if (empty($keyId)) {
            try {
                $apiUrl = $this->getAdminApiUrl();
                $domain = $this->getDynamicDomain();
                $response = Http::timeout(4)->post($apiUrl . '/client/subscription-details', [
                    'domain' => $domain,
                    'email'  => $userEmail ?: auth()->user()?->email,
                ]);
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['razorpay_key_id'])) {
                        $keyId = trim((string)$data['razorpay_key_id']);
                    }
                    if (!empty($data['razorpay_mode'])) {
                        $mode = strtolower((string)$data['razorpay_mode']) === 'test' ? 'test' : 'live';
                    }
                    if (array_key_exists('razorpay_active', $data)) {
                        $isActive = (bool) $data['razorpay_active'];
                    }
                }
            } catch (\Throwable $e) {
                // Ignore API lookup error
            }
        }

        // 3. Fallback to local .env if available
        if (empty($keyId)) {
            $keyId = trim((string) env('RAZORPAY_KEY', 'rzp_test_Tm7w1UBQW7LImt'));
        }
        if (empty($keySecret)) {
            $keySecret = trim((string) env('RAZORPAY_SECRET', ''));
        }

        return [
            'key_id'     => $keyId,
            'key_secret' => $keySecret,
            'mode'       => $mode,
            'is_active'  => $isActive,
        ];
    }

    /**
     * Get Subscription details for tenant application.
     */
    public function getSubscriptionDetails(?string $userEmail = null, ?string $domain = null): array
    {
        $domain = $domain ?: $this->getDynamicDomain();
        $userEmail = $userEmail ?: (auth()->user()?->email);

        // 1. Direct DB lookup on central admin_erp
        try {
            if ($this->isAdminDbConnected()) {
                $client = null;
                $setup = null;

                if (!empty($userEmail)) {
                    $client = DB::connection('admin_erp')->table('clients')
                        ->where('work_email', trim($userEmail))
                        ->first();
                }

                if ($client) {
                    $setup = DB::connection('admin_erp')->table('setups')
                        ->where('client_id', $client->id)
                        ->first();
                }

                if (!$setup && !empty($domain)) {
                    $cleanHost = $this->normalizeDomain($domain);
                    $setup = DB::connection('admin_erp')->table('setups')
                        ->where('domain', $cleanHost)
                        ->orWhere('domain', 'like', '%' . $cleanHost . '%')
                        ->first();
                    if ($setup && !$client && !empty($setup->client_id)) {
                        $client = DB::connection('admin_erp')->table('clients')->find($setup->client_id);
                    }
                }

                if (!$setup) {
                    $currentDb = config('database.connections.mysql.database');
                    if (!empty($currentDb)) {
                        $setup = DB::connection('admin_erp')->table('setups')
                            ->where('database_name', $currentDb)
                            ->first();
                        if ($setup && !$client && !empty($setup->client_id)) {
                            $client = DB::connection('admin_erp')->table('clients')->find($setup->client_id);
                        }
                    }
                }

                if ($setup || $client) {
                    $creds = $this->getRazorpayCredentials();
                    $today = Carbon::today('Asia/Kolkata');
                    $startDate = $client?->start_date ? Carbon::parse($client->start_date)->format('Y-m-d') : null;
                    $expiryDate = $client?->expiry_date ? Carbon::parse($client->expiry_date)->format('Y-m-d') : null;

                    $daysRemaining = null;
                    $isExpired = false;
                    if ($expiryDate) {
                        $endCarbon = Carbon::parse($expiryDate)->startOfDay();
                        $daysRemaining = (int) $today->diffInDays($endCarbon, false);
                        $isExpired = ($daysRemaining < 0);
                    }

                    $planName = $setup?->plan_name ?: ($client?->billing_title ?: 'Standard ERP Plan');
                    $billingCycle = !empty($client?->billing_title) ? $client->billing_title : ($setup?->billing_cycle ?: 'Monthly');

                    $isWithGst = (strtolower(str_replace('_', '', (string)($client?->gst_type ?? ''))) === 'withgst' || (int)($client?->is_gst ?? 0) === 1);
                    $baseAmount = (float)($client?->base_amount ?: ($setup?->amount ?? (is_array($client?->amount) ? (reset($client->amount) ?: 0) : ($client?->amount ?? 350.00))));
                    $taxAmount = (float)($client?->tax_amount ?: ($client?->gst_amount ?: ($isWithGst && !empty($client?->gst_rate) ? round(($baseAmount * (float)$client->gst_rate) / 100, 2) : 0)));
                    $totalAmount = (float)($client?->total_amount ?: ($isWithGst ? ($baseAmount + $taxAmount) : $baseAmount));
                    $gstRate = (float)($client?->gst_rate ?? $client?->gst_percentage ?? 0);
                    $gstNumber = $client?->gst_number ?? null;
                    $state = $client?->state ?? ($client?->location ?? null);

                    $renewalAmount = (float)($setup?->renewal_amount ?? ($client?->renewal_amount ?? $baseAmount));
                    $anchorDay = (int) ($client?->billing_anchor_day ?? 0);
                    if ($anchorDay < 1 || $anchorDay > 31) {
                        $anchorDay = $startDate ? (int) Carbon::parse($startDate)->day : ($expiryDate ? (int) Carbon::parse($expiryDate)->day : 1);
                    }

                    // Resolve current active cycle start date (not original purchase start_date when already renewed)
                    $activeCycleStartDate = $startDate;
                    $latestCompletedRenewal = DB::connection('admin_erp')->table('renewals')
                        ->where('client_id', $client?->id)
                        ->where('renewal_status', 'Completed')
                        ->orderByDesc('id')
                        ->first();
                    if ($latestCompletedRenewal && !empty($latestCompletedRenewal->new_end_date)) {
                        $latestRenewalTx = DB::connection('admin_erp')->table('transactions')
                            ->where('renewal_id', $latestCompletedRenewal->id)
                            ->where('status', 'paid')
                            ->orderByDesc('id')
                            ->first();
                        $paidCycles = (int) ($latestRenewalTx?->cycles_charged ?? 1);
                        if ($paidCycles > 1) {
                            $endCarbon = Carbon::parse($latestCompletedRenewal->new_end_date);
                            $activeCycleStartDate = (str_contains(strtolower($billingCycle), 'year')
                                ? $endCarbon->copy()->subYear()
                                : $endCarbon->copy()->subMonth())->format('Y-m-d');
                        } elseif ($latestRenewalTx && !empty($latestRenewalTx->start_date) && !empty($latestRenewalTx->end_date) && $latestRenewalTx->start_date < $latestRenewalTx->end_date) {
                            $activeCycleStartDate = Carbon::parse($latestRenewalTx->start_date)->format('Y-m-d');
                        } elseif (!empty($latestCompletedRenewal->previous_end_date) && $latestCompletedRenewal->previous_end_date < $latestCompletedRenewal->new_end_date) {
                            $activeCycleStartDate = Carbon::parse($latestCompletedRenewal->previous_end_date)->format('Y-m-d');
                        }
                    }

                    $availablePlans = DB::connection('admin_erp')->table('memberships')->where('status', 'Active')->get();

                    return [
                        'success'         => true,
                        'razorpay_key_id' => $creds['key_id'],
                        'company_name'    => 'Fablead Developers Technolab',
                        'client'          => $client ? (array) $client : null,
                        'current_subscription' => [
                            'plan_name'           => $planName,
                            'billing_cycle'       => $billingCycle,
                            'amount'              => $baseAmount,
                            'base_amount'         => $baseAmount,
                            'tax_amount'          => $taxAmount,
                            'gst_amount'          => $taxAmount,
                            'total_amount'        => $totalAmount,
                            'is_gst'              => $isWithGst ? 1 : 0,
                            'gst_type'            => $client?->gst_type ?? ($isWithGst ? 'withGst' : 'withoutGst'),
                            'gst_rate'            => $gstRate,
                            'gst_number'          => $gstNumber,
                            'state'               => $state,
                            'renewal_amount'      => $renewalAmount,
                            'start_date'          => $activeCycleStartDate,
                            'original_start_date' => $startDate,
                            'billing_anchor_day'  => $anchorDay,
                            'expiry_date'         => $expiryDate,
                            'days_remaining'      => $daysRemaining !== null ? max(0, $daysRemaining) : null,
                            'is_expired'          => $isExpired,
                            'status'              => $isExpired ? 'Expired' : ($client?->status ?: 'Active'),
                        ],
                        'available_plans' => $availablePlans->map(fn($p) => (array)$p)->toArray(),
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('AdminProductService DB error for subscription details: ' . $e->getMessage());
        }

        // 2. HTTP API lookup
        try {
            $apiUrl = $this->getAdminApiUrl();
            $response = Http::timeout(5)->get($apiUrl . '/client/subscription-details', [
                'domain' => $domain,
                'email'  => $userEmail,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['success']) || !empty($data['current_subscription'])) {
                    return $data;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('AdminProductService API subscription details error: ' . $e->getMessage());
        }

        // 3. Local fallback from tenant plans table
        $localPlan = auth()->user()?->getActivePlan() ?: Plan::latest('id')->first();
        $creds = $this->getRazorpayCredentials();

        $startDate = $localPlan?->start_date ? Carbon::parse($localPlan->start_date)->format('Y-m-d') : null;
        $expiryDate = $localPlan?->end_date ? Carbon::parse($localPlan->end_date)->format('Y-m-d') : null;

        $daysRemaining = null;
        $isExpired = false;
        if ($expiryDate) {
            $endCarbon = Carbon::parse($expiryDate)->startOfDay();
            $daysRemaining = (int) Carbon::today('Asia/Kolkata')->diffInDays($endCarbon, false);
            $isExpired = ($daysRemaining < 0);
        }

        return [
            'success'         => true,
            'razorpay_key_id' => $creds['key_id'],
            'company_name'    => 'Fablead Developers Technolab',
            'client'          => null,
            'current_subscription' => [
                'plan_name'      => $localPlan?->name ?? 'Inventory & Billing Plan',
                'billing_cycle'  => $localPlan?->duration ?? 'Monthly',
                'amount'         => (float)($localPlan?->total_amount ?? ($localPlan?->price ?? 350.00)),
                'renewal_amount' => (float)($localPlan?->renewal_price ?? ($localPlan?->total_amount ?? 200.00)),
                'start_date'     => $startDate,
                'expiry_date'    => $expiryDate,
                'days_remaining' => $daysRemaining !== null ? max(0, $daysRemaining) : null,
                'is_expired'     => $isExpired,
                'status'         => $isExpired ? 'Expired' : 'Active',
            ],
            'available_plans' => [],
        ];
    }

    /**
     * Get plan details helper.
     */
    public function getPlanDetails(?string $userEmail = null, ?string $domain = null): array
    {
        $sub = $this->getSubscriptionDetails($userEmail, $domain);
        $curr = $sub['current_subscription'] ?? [];

        return [
            'plan_name'           => $curr['plan_name'] ?? 'Inventory & Billing Plan',
            'renewal_amount'      => (float)($curr['renewal_amount'] ?? 200.00),
            'amount'              => (float)($curr['amount'] ?? 350.00),
            'billing_cycle'       => $curr['billing_cycle'] ?? 'Monthly',
            'client_id'           => $sub['client']['id'] ?? null,
            'start_date'          => $curr['start_date'] ?? null,
            'original_start_date' => $curr['original_start_date'] ?? null,
            'billing_anchor_day'  => $curr['billing_anchor_day'] ?? null,
            'expiry_date'         => !empty($curr['expiry_date']) ? Carbon::parse($curr['expiry_date'])->format('d-m-Y') : null,
            'days_remaining'      => $curr['days_remaining'] ?? null,
            'is_expired'          => $curr['is_expired'] ?? false,
        ];
    }

    /**
     * Create Razorpay Order dynamically.
     */
    public function createRazorpayOrder(?User $user = null, ?float $amount = null, ?string $planName = null, bool $allowClientMode = false): array
    {
        $user = $user ?: auth()->user();
        $tenant = function_exists('tenant') ? tenant() : null;
        $userEmail = $user?->email ?? ($tenant['email'] ?? null);
        $userName = $user?->name ?? ($tenant['client_name'] ?? 'Valued Client');
        $userContact = $user?->mobile ?? ($user?->phone ?? ($tenant['mobile'] ?? '9824734531'));

        $creds = $this->getRazorpayCredentials($userEmail);
        $domain = $this->getDynamicDomain($user);
        $planDetails = $this->getPlanDetails($userEmail, $domain);

        $renewalAmount = $amount ?: ($planDetails['renewal_amount'] ?: 200.00);
        $amountInPaise = (int) round($renewalAmount * 100);
        $planName = $planName ?: ($planDetails['plan_name'] ?: 'Inventory & Billing Plan');

        if (isset($creds['is_active']) && !$creds['is_active']) {
            throw new \Exception('Razorpay payment gateway is currently inactive in Admin Settings.');
        }

        if (empty($creds['key_id'])) {
            throw new \Exception('Razorpay Key ID is not configured. Please add Key ID in Admin Settings.');
        }

        $orderId = null;
        $companyName = 'Fablead Developers Technolab';
        $centralError = null;

        // 1. Try central API /client/create-order (uses active Live/Test secret key on Admin Products)
        if (!$allowClientMode) {
            try {
                $apiUrl = $this->getAdminApiUrl();
                $apiResp = Http::timeout(8)->post($apiUrl . '/client/create-order', [
                    'amount'       => $renewalAmount,
                    'currency'     => 'INR',
                    'client_id'    => $tenant['client_id'] ?? $planDetails['client_id'] ?? null,
                    'domain'       => $domain,
                    'email'        => $userEmail,
                    'name'         => $userName,
                    'contact'      => $userContact,
                    'payment_type' => 'renewal',
                    'description'  => 'Plan renewal for ' . $userName . ' (' . $planName . ')',
                ]);

                if ($apiResp->successful()) {
                    $apiData = $apiResp->json();
                    $orderId = $apiData['order_id'] ?? ($apiData['data']['order_id'] ?? null);
                    $apiKeyId = $apiData['data']['key_id'] ?? ($apiData['key_id'] ?? null);
                    if (!empty($apiKeyId)) {
                        $creds['key_id'] = trim((string) $apiKeyId);
                    }
                    if (!empty($apiData['data']['name'])) {
                        $companyName = $apiData['data']['name'];
                    }
                } else {
                    $centralError = $apiResp->json('message') ?: null;
                }
            } catch (\Throwable $e) {
                Log::warning('Central API create-order call: ' . $e->getMessage());
            }
        }

        // 2. Direct Razorpay API call if central API didn't return an order and secret is available
        if (empty($orderId) && !empty($creds['key_secret']) && !$allowClientMode) {
            try {
                $response = Http::withBasicAuth($creds['key_id'], $creds['key_secret'])
                    ->timeout(10)
                    ->post('https://api.razorpay.com/v1/orders', [
                        'amount'   => $amountInPaise,
                        'currency' => 'INR',
                        'receipt'  => 'rcpt_' . uniqid(),
                        'notes'    => [
                            'email'        => $userEmail,
                            'client_name'  => $userName,
                            'plan_name'    => $planName,
                            'payment_type' => 'renewal',
                        ],
                    ]);

                if ($response->successful()) {
                    $orderData = $response->json();
                    $orderId = $orderData['id'];
                } else {
                    $errJson = $response->json();
                    $errorDesc = $errJson['error']['description'] ?? ($errJson['message'] ?? $response->body());
                    Log::error('Direct Razorpay create order failed: ' . $response->body());
                    throw new \Exception("Razorpay Error ({$response->status()}): " . $errorDesc . ". Please verify Razorpay Key ID & Secret Key in Settings.");
                }
            } catch (\Exception $e) {
                throw $e;
            }
        } elseif (empty($orderId) && !$allowClientMode && !empty($centralError)) {
            throw new \Exception($centralError);
        }

        return [
            'order_id'         => $orderId,
            'amount'           => $amountInPaise,
            'amount_in_rupees' => $renewalAmount,
            'currency'         => 'INR',
            'key_id'           => $creds['key_id'],
            'mode'             => $creds['mode'] ?? 'live',
            'name'             => $companyName,
            'description'      => 'Renewal for ' . $planName,
            'prefill'          => [
                'name'    => $userName,
                'email'   => $userEmail ?? '',
                'contact' => $userContact,
            ],
        ];
    }

    /**
     * Record renewal and sync dual database.
     */
    public function recordRenewal(array $paymentData): array
    {
        $user = auth()->user();
        if (!$user && !empty($paymentData['email'])) {
            $user = User::where('email', trim($paymentData['email']))->first();
        }

        return $this->completeRenewal($user, $paymentData);
    }

    /**
     * Complete renewal: update local tenant database AND central admin_products database.
     */
    public function completeRenewal(?User $user, array $paymentData): array
    {
        $creds = $this->getRazorpayCredentials();
        $domain = $this->getDynamicDomain($user);
        $planDetails = $this->getPlanDetails($user?->email, $domain);

        $orderId = $paymentData['razorpay_order_id'] ?? null;
        $paymentId = $paymentData['razorpay_payment_id'] ?? ('pay_' . uniqid());
        $signature = $paymentData['razorpay_signature'] ?? null;

        // Verify Razorpay signature if secret is present and not a free renewal
        $isFree = ((float)($paymentData['amount'] ?? 0) <= 0) || !empty($paymentData['is_free']);
        if (!$isFree && !empty($creds['key_secret']) && !empty($orderId) && !empty($signature) && !str_starts_with((string)$signature, 'free_')) {
            $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $creds['key_secret']);
            if (!hash_equals($expectedSignature, $signature)) {
                throw new \Exception('Invalid Razorpay payment signature.');
            }
        }

        $renewalAmount = (float)($paymentData['amount'] ?? ($planDetails['renewal_amount'] ?? 200.00));
        $planName = $paymentData['plan_name'] ?? ($planDetails['plan_name'] ?? 'Inventory & Billing Plan');
        $billingCycle = strtolower((string)($paymentData['billing_cycle'] ?? ($planDetails['billing_cycle'] ?? 'monthly')));
        $cycles = max(1, (int) ($paymentData['cycles'] ?? ($paymentData['cycles_charged'] ?? 1)));
        $anchorMode = (string) ($paymentData['anchor_mode'] ?? 'keep_anchor_charge_all');

        // Calculate payment date (actual transaction date) and cycle start/end dates
        $today = Carbon::today('Asia/Kolkata');
        $paymentDate = !empty($paymentData['payment_date'])
            ? Carbon::parse($paymentData['payment_date'], 'Asia/Kolkata')->startOfDay()
            : $today->copy();
        $paymentDateStr = $paymentDate->toDateString();

        $localPlan = $user?->getActivePlan() ?: Plan::latest('id')->first();
        $existingExpiry = null;
        if ($localPlan && !empty($localPlan->end_date)) {
            $existingExpiry = Carbon::parse($localPlan->end_date, 'Asia/Kolkata')->startOfDay();
        } elseif (!empty($planDetails['expiry_date'])) {
            $existingExpiry = Carbon::parse($planDetails['expiry_date'], 'Asia/Kolkata')->startOfDay();
        }

        $anchorService = app(\App\Services\BillingAnchorService::class);
        $anchorDay = (int) ($planDetails['billing_anchor_day'] ?? 0);
        if ($anchorDay < 1 || $anchorDay > 31) {
            $anchorDay = $localPlan
                ? $anchorService->getAnchorDay($localPlan)
                : (!empty($planDetails['original_start_date'])
                    ? (int) Carbon::parse($planDetails['original_start_date'])->day
                    : ($existingExpiry ? (int) $existingExpiry->day : (int) $paymentDate->day));
        }

        $isActive = ($existingExpiry && $existingExpiry->gte($today));

        if ($anchorMode === 'reset_anchor') {
            $anchorDay = (int) $paymentDate->day;
            $newStartDate = $paymentDateStr;
            $newEndDate = !empty($paymentData['new_end_date'])
                ? Carbon::parse($paymentData['new_end_date'], 'Asia/Kolkata')->toDateString()
                : $anchorService->stepForwardOneCycle($paymentDate, $anchorDay, $billingCycle, $cycles)->toDateString();
        } elseif ($isActive) {
            // Active plan: start from current expiry and extend forward
            $newStartDate = $existingExpiry->toDateString();
            $newEndDate = !empty($paymentData['new_end_date'])
                ? Carbon::parse($paymentData['new_end_date'], 'Asia/Kolkata')->toDateString()
                : $anchorService->stepForwardOneCycle($existingExpiry, $anchorDay, $billingCycle, $cycles)->toDateString();
        } else {
            // Expired plan: start from current month's anchor day (e.g. 01-12-2026 when anchorDay=1 on 04-12-2026),
            // unless current month's anchor day is still in the future (e.g. anchorDay=15 on 08-12-2026 -> use existingExpiry 15-11-2026).
            $clampedDay = min($anchorDay, $paymentDate->daysInMonth);
            $currentMonthAnchor = $paymentDate->copy()->setDay($clampedDay)->startOfDay();
            if ($existingExpiry && $currentMonthAnchor->greaterThan($paymentDate)) {
                $newStartDate = $existingExpiry->toDateString();
                $newEndDate = !empty($paymentData['new_end_date'])
                    ? Carbon::parse($paymentData['new_end_date'], 'Asia/Kolkata')->toDateString()
                    : $anchorService->stepForwardOneCycle($existingExpiry, $anchorDay, $billingCycle, $cycles)->toDateString();
            } else {
                $newStartDate = $currentMonthAnchor->toDateString();

                if (!empty($paymentData['new_end_date'])) {
                    $newEndDate = Carbon::parse($paymentData['new_end_date'], 'Asia/Kolkata')->toDateString();
                } else {
                    $steppedFromCurrent = $anchorService->stepForwardOneCycle($currentMonthAnchor, $anchorDay, $billingCycle, $cycles);
                    $steppedFromExpiry = $existingExpiry
                        ? $anchorService->stepForwardOneCycle($existingExpiry, $anchorDay, $billingCycle, $cycles)
                        : null;

                    if ($cycles > 1 && $steppedFromExpiry && $steppedFromExpiry->greaterThan($currentMonthAnchor)) {
                        $newEndDate = $steppedFromExpiry->toDateString();
                    } else {
                        $newEndDate = $steppedFromCurrent->toDateString();
                    }
                }
            }
        }

        // Guard: end_date must always be strictly after start_date (never store same start and end date)
        if (Carbon::parse($newEndDate, 'Asia/Kolkata')->lte(Carbon::parse($newStartDate, 'Asia/Kolkata'))) {
            $newEndDate = $anchorService->stepForwardOneCycle(
                Carbon::parse($newStartDate, 'Asia/Kolkata'),
                $anchorDay,
                $billingCycle,
                $cycles
            )->toDateString();
        }

        // Calculate tax breakdown if GST is configured
        $isWithGst = !empty($planDetails['current_subscription']['is_gst']) || !empty($localPlan?->is_gst);
        $gstRate = (float)($planDetails['current_subscription']['gst_rate'] ?? ($localPlan?->gst_rate ?? 0));
        $baseAmount = $renewalAmount;
        $taxAmount = 0.00;
        $cgstAmount = 0.00;
        $sgstAmount = 0.00;
        $igstAmount = 0.00;

        if ($isWithGst && $gstRate > 0) {
            $baseAmount = round($renewalAmount / (1 + ($gstRate / 100)), 2);
            $taxAmount = round($renewalAmount - $baseAmount, 2);
            $cgstAmount = round($taxAmount / 2, 2);
            $sgstAmount = round($taxAmount - $cgstAmount, 2);
        }

        // Preserve single-cycle unit renewal price when charging multiple overdue cycles or GST-inclusive amounts
        if (!empty($paymentData['unit_amount']) && (float) $paymentData['unit_amount'] > 0) {
            $unitRenewalPrice = (float) $paymentData['unit_amount'];
        } elseif ($cycles > 1 && $localPlan && (float) ($localPlan->renewal_price ?? 0) > 0 && (float) $localPlan->renewal_price < $baseAmount) {
            $unitRenewalPrice = (float) $localPlan->renewal_price;
        } elseif (!empty($planDetails['renewal_amount']) && (float) $planDetails['renewal_amount'] > 0 && ($cycles === 1 || (float) $planDetails['renewal_amount'] < $baseAmount)) {
            $unitRenewalPrice = (float) $planDetails['renewal_amount'];
        } elseif ($cycles > 1 && $baseAmount > 0) {
            $unitRenewalPrice = round($baseAmount / $cycles, 2);
        } elseif ($localPlan && (float) ($localPlan->renewal_price ?? 0) > 0) {
            $unitRenewalPrice = (float) $localPlan->renewal_price;
        } else {
            $unitRenewalPrice = $baseAmount;
        }

        $txPeriodStart = $newStartDate;
        if ($cycles > 1) {
            $newEndCarbon = Carbon::parse($newEndDate, 'Asia/Kolkata');
            $txPeriodStart = str_contains($billingCycle, 'year')
                ? $newEndCarbon->copy()->subYears($cycles)->toDateString()
                : $newEndCarbon->copy()->subMonths($cycles)->toDateString();
        }

        // 1. INSERT NEW PLAN RECORD IN LOCAL DATABASE
        DB::beginTransaction();
        try {
            Plan::where('is_active', 1)->update(['is_active' => 0]);

            $newPlanData = [
                'name'               => $planName,
                'price'              => $baseAmount,
                'final_price'        => $baseAmount,
                'base_amount'        => $baseAmount,
                'tax_amount'         => $taxAmount,
                'gst_amount'         => $taxAmount,
                'total_amount'       => $renewalAmount,
                'total_price'        => $renewalAmount,
                'renewal_price'      => $unitRenewalPrice,
                'discount_percent'   => $localPlan?->discount_percent ?? 0,
                'billing_anchor_day' => $anchorDay,
                'start_date'         => $txPeriodStart,
                'end_date'           => $newEndDate,
                'subtitle'           => $localPlan?->subtitle ?? ('Renewed by ' . ($user?->name ?? 'Client')),
                'user_limit'         => $localPlan?->user_limit,
                'branch_limit'       => $localPlan?->branch_limit,
                'storage_limit'      => $localPlan?->storage_limit ?? null,
                'features'           => $localPlan?->features ?? [],
                'is_gst'             => $isWithGst ? 1 : 0,
                'gst_type'           => $isWithGst ? 'withGst' : 'withoutGst',
                'gst_rate'           => $gstRate,
                'gst_percentage'     => $gstRate,
                'is_active'          => 1,
                'duration'           => str_contains($billingCycle, 'year') ? 'year' : 'month',
                'sub_branch_id'      => $localPlan?->sub_branch_id ?? ($user?->branch_id ?? 1),
            ];
            $planCols = Schema::getColumnListing('plans');
            if (!empty($planCols)) {
                $newPlanData = array_intersect_key($newPlanData, array_flip($planCols));
            }
            $newPlan = Plan::create($newPlanData);
            $activePlanId = $newPlan->id;

            if ($user) {
                $user->update([
                    'plan_id' => $activePlanId,
                    'status'  => 1,
                ]);
            }

            // 1b. INSERT TRANSACTION RECORD IN LOCAL TRANSACTIONS TABLE
            $localTxData = [
                'user_id'             => $user?->id,
                'plan_id'             => $activePlanId,
                'client_id'           => $planDetails['client_id'] ?? ($user?->id ?? 1),
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
                'amount'              => $renewalAmount,
                'currency'            => 'INR',
                'status'              => 'paid',
                'payment_method'      => $paymentData['payment_method'] ?? 'Razorpay',
                'payment_type'        => 'renewal',
                'period_start'        => $txPeriodStart,
                'period_end'          => $newEndDate,
                'cycles_charged'      => $cycles,
                'unit_amount'         => $unitRenewalPrice,
                'discount_amount'     => (float) ($paymentData['discount_amount'] ?? 0),
                'anchor_mode'         => $anchorMode,
                'description'         => 'Plan renewal for ' . ($user?->name ?? 'Client') . ' (' . $planName . ')',
                'gst_type'            => $isWithGst ? 'withGst' : 'withoutGst',
                'gst_rate'            => $gstRate,
                'base_amount'         => $baseAmount,
                'tax_amount'          => $taxAmount,
                'cgst_amount'         => $cgstAmount,
                'sgst_amount'         => $sgstAmount,
                'igst_amount'         => $igstAmount,
                'total_amount'        => $renewalAmount,
                'client_gstin'        => $planDetails['current_subscription']['gst_number'] ?? null,
            ];
            $localTxCols = Schema::getColumnListing('transactions');
            if (!empty($localTxCols)) {
                $localTxData = array_intersect_key($localTxData, array_flip($localTxCols));
            }
            $txn = Transaction::create($localTxData);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Local Plan Renewal DB update error: ' . $e->getMessage());
            throw $e;
        }

        // 2. UPDATE CENTRAL DATABASE (admin_erp) DIRECTLY IF CONNECTED
        try {
            if ($this->isAdminDbConnected()) {
                $adminDb = DB::connection('admin_erp');

                $clientId = $planDetails['client_id'] ?? null;
                if (!$clientId && $user && !empty($user->email)) {
                    $c = $adminDb->table('clients')->where('work_email', trim($user->email))->first();
                    $clientId = $c?->id;
                }

                if (!$clientId) {
                    $currentDb = config('database.connections.mysql.database');
                    $s = $adminDb->table('setups')
                        ->where('database_name', $currentDb)
                        ->orWhere('domain', $domain)
                        ->first();
                    $clientId = $s?->client_id;
                }

                if (!$clientId) {
                    $clientId = 1;
                }

                if ($clientId) {
                    $existingAdminClient = $adminDb->table('clients')->where('id', $clientId)->first();
                    $clientUpdateData = [
                        'status'      => 'Active',
                        'expiry_date' => $newEndDate,
                        'updated_at'  => now(),
                    ];
                    if ($anchorMode === 'reset_anchor' || empty($existingAdminClient?->start_date)) {
                        $clientUpdateData['start_date'] = $newStartDate;
                        $clientUpdateData['billing_anchor_day'] = $anchorDay;
                    }
                    $adminDb->table('clients')->where('id', $clientId)->update($clientUpdateData);
                }

                $resolvedDomain = $this->getDynamicDomain($user);
                $currentDb = config('database.connections.mysql.database');
                $setupQuery = $adminDb->table('setups')
                    ->where(function ($q) use ($clientId, $resolvedDomain, $currentDb) {
                        if ($clientId) {
                            $q->where('client_id', $clientId);
                        }
                        if (!empty($resolvedDomain)) {
                            $q->orWhere('domain', $resolvedDomain);
                        }
                        if (!empty($currentDb)) {
                            $q->orWhere('database_name', $currentDb);
                        }
                    });
                $existingSetup = (clone $setupQuery)->first();
                $setupUpdateData = [
                    'status'     => 'Active',
                    'plan_name'  => $planName,
                    'updated_at' => now(),
                ];
                if ($existingSetup && (empty($existingSetup->renewal_amount) || (float) $existingSetup->renewal_amount <= 0) && $unitRenewalPrice > 0) {
                    $setupUpdateData['renewal_amount'] = $unitRenewalPrice;
                }
                $setupQuery->update($setupUpdateData);

                // Renewal record
                $existingRenewal = $clientId
                    ? $adminDb->table('renewals')
                        ->where('client_id', $clientId)
                        ->whereIn('renewal_status', ['Upcoming', 'Overdue', 'Pending'])
                        ->first()
                    : null;

                $periodDesc = 'Period: ' . $txPeriodStart . ' to ' . $newEndDate;

                if ($existingRenewal) {
                    $adminDb->table('renewals')->where('id', $existingRenewal->id)->update([
                        'renewal_status'    => 'Completed',
                        'amount'            => $renewalAmount,
                        'previous_end_date' => $existingExpiry?->toDateString(),
                        'renewal_date'      => $paymentDateStr,
                        'new_end_date'      => $newEndDate,
                        'notes'             => 'Renewed via Client ERP Razorpay Checkout (' . $periodDesc . ')',
                        'updated_at'        => now(),
                    ]);
                } elseif ($clientId) {
                    $adminDb->table('renewals')->insert([
                        'client_id'         => $clientId,
                        'renewal_status'    => 'Completed',
                        'amount'            => $renewalAmount,
                        'previous_end_date' => $existingExpiry?->toDateString(),
                        'renewal_date'      => $paymentDateStr,
                        'new_end_date'      => $newEndDate,
                        'notes'             => 'Renewed via Client ERP Razorpay Checkout (' . $periodDesc . ')',
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ]);
                }

                // Central transaction record
                $existingTx = null;
                if (!empty($paymentId)) {
                    $existingTx = $adminDb->table('transactions')->where('razorpay_payment_id', $paymentId)->first();
                }
                if (!$existingTx && !empty($orderId)) {
                    $existingTx = $adminDb->table('transactions')->where('razorpay_order_id', $orderId)->first();
                }

                $adminTxData = [
                    'user_id'             => null,
                    'client_id'           => $clientId,
                    'razorpay_order_id'   => $orderId,
                    'razorpay_payment_id' => $paymentId,
                    'razorpay_signature'  => $signature,
                    'amount'              => $renewalAmount,
                    'currency'            => 'INR',
                    'status'              => 'paid',
                    'payment_method'      => $paymentData['payment_method'] ?? 'Razorpay',
                    'payment_type'        => 'renewal',
                    'start_date'          => $txPeriodStart,
                    'end_date'            => $newEndDate,
                    'cycles_charged'      => $cycles,
                    'anchor_mode'         => $anchorMode,
                    'description'         => 'Plan renewal for ' . ($user?->name ?? 'Client') . ' (' . $periodDesc . ')',
                    'gst_type'            => $isWithGst ? 'withGst' : 'withoutGst',
                    'gst_rate'            => $gstRate,
                    'base_amount'         => $baseAmount,
                    'tax_amount'          => $taxAmount,
                    'cgst_amount'         => $cgstAmount,
                    'sgst_amount'         => $sgstAmount,
                    'igst_amount'         => $igstAmount,
                    'total_amount'        => $renewalAmount,
                    'client_gstin'        => $planDetails['current_subscription']['gst_number'] ?? null,
                    'updated_at'          => now(),
                ];

                $existingTxCols = \Illuminate\Support\Facades\Schema::connection('admin_erp')->getColumnListing('transactions');
                if (!empty($existingTxCols)) {
                    $adminTxData = array_intersect_key($adminTxData, array_flip($existingTxCols));
                }

                if ($existingTx) {
                    $adminDb->table('transactions')->where('id', $existingTx->id)->update($adminTxData);
                } else {
                    $adminTxData['created_at'] = now();
                    $adminDb->table('transactions')->insert($adminTxData);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Central admin_products DB direct sync error: ' . $e->getMessage());
        }

        // 3. CALL HTTP API OF CENTRAL ADMIN TO ENSURE SYNC
        try {
            $apiUrl = $this->getAdminApiUrl();
            $domain = $this->getDynamicDomain($user);
            $currentDb = config('database.connections.mysql.database');

            $apiPayload = [
                'client_id'           => $planDetails['client_id'] ?? null,
                'domain'              => $domain,
                'database_name'       => $currentDb,
                'email'               => $user?->email,
                'amount'              => $renewalAmount,
                'base_amount'         => $baseAmount,
                'tax_amount'          => $taxAmount,
                'unit_amount'         => $unitRenewalPrice,
                'discount_amount'     => (float) ($paymentData['discount_amount'] ?? 0),
                'cycles_count'        => (int) ($paymentData['cycles_count'] ?? $cycles),
                'cycles_charged'      => $cycles,
                'anchor_mode'         => $anchorMode,
                'plan_name'           => $planName,
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
                'billing_cycle'       => $billingCycle,
                'previous_end_date'   => $existingExpiry?->toDateString(),
                'start_date'          => $newStartDate,
                'tx_start_date'       => $txPeriodStart,
                'end_date'            => $newEndDate,
                'payment_date'        => $paymentDateStr,
                'renewal_date'        => $paymentDateStr,
                'notes'               => $paymentData['notes'] ?? 'Client ERP Online Renewal',
            ];

            Http::timeout(8)->post($apiUrl . '/client/record-renewal', $apiPayload);
        } catch (\Throwable $e) {
            Log::error('Central admin_products HTTP sync error: ' . $e->getMessage());
        }

        // Clear TenantManager lookup cache so immediate re-login picks up renewed Active status
        try {
            $tenancy = app(TenantManager::class);
            $tenancy->forgetCurrentCache();
            if (!empty($domain)) {
                $tenancy->forgetCachedHost($domain);
            }
            if (!empty($planDetails['setup_id'])) {
                $tenancy->forgetCachedId((int) $planDetails['setup_id']);
            }
        } catch (\Throwable) {
        }

        return [
            'success'        => true,
            'message'        => 'Plan renewed successfully until ' . Carbon::parse($newEndDate)->format('d-m-Y'),
            'plan_name'      => $planName,
            'new_end_date'   => Carbon::parse($newEndDate)->format('d-m-Y'),
            'amount_paid'    => $renewalAmount,
            'transaction_id' => $txn->id ?? null,
            'plan_id'        => $activePlanId ?? null,
        ];
    }

    /**
     * Get transaction history for tenant client.
     */
    public function getTransactionHistory(?User $user = null): array
    {
        $user = $user ?: auth()->user();
        $domain = $this->getDynamicDomain($user);

        // 1. Fetch from local transactions table
        $localTransactions = [];
        try {
            $localTransactions = Transaction::orderBy('id', 'desc')->get()->map(function ($tx) {
                $item = $tx->toArray();
                if (empty($item['period_start']) && $tx->created_at) {
                    $item['period_start'] = Carbon::parse($tx->created_at)->format('Y-m-d');
                    $item['period_end']   = Carbon::parse($tx->created_at)->addYear()->format('Y-m-d');
                }
                return $item;
            })->toArray();
        } catch (\Throwable $e) {
            Log::warning('Local transaction fetch notice: ' . $e->getMessage());
        }

        // 2. Direct admin DB connection if reachable
        $centralTransactions = [];
        try {
            if ($this->isAdminDbConnected()) {
                $clientId = null;
                if ($user && !empty($user->email)) {
                    $c = DB::connection('admin_erp')->table('clients')->where('work_email', trim($user->email))->first();
                    $clientId = $c?->id;
                }
                if (!$clientId && !empty($domain)) {
                    $cleanHost = $this->normalizeDomain($domain);
                    $s = DB::connection('admin_erp')->table('setups')
                        ->where('domain', $cleanHost)
                        ->orWhere('domain', 'like', '%' . $cleanHost . '%')
                        ->first();
                    $clientId = $s?->client_id;
                }
                if (!$clientId) {
                    $clientId = 1;
                }

                if ($clientId) {
                    $txs = DB::connection('admin_erp')->table('transactions')
                        ->where('client_id', $clientId)
                        ->orderBy('id', 'desc')
                        ->get();

                    if ($txs->isNotEmpty()) {
                        $client = DB::connection('admin_erp')->table('clients')->find($clientId);
                        $latestTxId = $txs->first()->id;

                        $centralTransactions = $txs->map(function ($tx) use ($client, $latestTxId) {
                            $item = (array) $tx;
                            $pStart = null;
                            $pEnd = null;

                            if (!empty($item['start_date']) && !empty($item['end_date'])) {
                                $pStart = Carbon::parse($item['start_date'])->format('Y-m-d');
                                $pEnd = Carbon::parse($item['end_date'])->format('Y-m-d');
                            }

                            if (!$pStart && !empty($item['description']) && preg_match('/Period:\s*([0-9]{4}-[0-9]{2}-[0-9]{2})\s*to\s*([0-9]{4}-[0-9]{2}-[0-9]{2})/i', $item['description'], $m)) {
                                $pStart = $m[1];
                                $pEnd = $m[2];
                            }

                            if (!$pStart && $item['id'] === $latestTxId && $client && !empty($client->start_date) && !empty($client->expiry_date)) {
                                $pStart = Carbon::parse($client->start_date)->format('Y-m-d');
                                $pEnd = Carbon::parse($client->expiry_date)->format('Y-m-d');
                            }

                            if (!$pStart) {
                                $created = $item['created_at'] ? Carbon::parse($item['created_at']) : Carbon::today();
                                $pStart = $created->format('Y-m-d');
                                $pEnd = $created->copy()->addYear()->format('Y-m-d');
                            }

                            $item['period_start'] = $pStart;
                            $item['period_end'] = $pEnd;

                            return $item;
                        })->toArray();
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Direct admin DB transaction fetch error: ' . $e->getMessage());
        }

        // 3. Fallback to central HTTP API if direct DB didn't return any
        if (empty($centralTransactions)) {
            try {
                $apiUrl = $this->getAdminApiUrl();
                $email = $user?->email;
                $currentDb = config('database.connections.mysql.database');

                $response = Http::timeout(6)->get($apiUrl . '/client/billing-history', [
                    'email'         => $email,
                    'domain'        => $domain,
                    'database_name' => $currentDb,
                ]);

                if ($response->successful()) {
                    $resData = $response->json();
                    if (!empty($resData['data']) && is_array($resData['data'])) {
                        $centralTransactions = $resData['data'];
                    }
                }
            } catch (\Throwable $e) {
                Log::error('Central API billing-history fetch error: ' . $e->getMessage());
            }
        }

        // 4. Sync central transactions to local transactions table (insert missing and update existing cycle/period metadata)
        if (!empty($centralTransactions)) {
            try {
                $localTxCols = Schema::getColumnListing('transactions');
                foreach ($centralTransactions as $ctx) {
                    $ref = !empty($ctx['razorpay_payment_id']) ? $ctx['razorpay_payment_id'] : ('admin_tx_' . ($ctx['id'] ?? uniqid()));
                    $existingLocal = Transaction::where('razorpay_payment_id', $ref)
                        ->orWhere(function ($q) use ($ctx) {
                            if (!empty($ctx['razorpay_order_id'])) {
                                $q->where('razorpay_order_id', $ctx['razorpay_order_id']);
                            }
                        })->first();

                    $ctxCycles = max(1, (int) ($ctx['cycles_charged'] ?? 1));
                    $ctxStart = $ctx['period_start'] ?? ($ctx['start_date'] ?? null);
                    $ctxEnd = $ctx['period_end'] ?? ($ctx['end_date'] ?? null);
                    $ctxIsRenewal = strtolower((string) ($ctx['payment_type'] ?? 'renewal')) === 'renewal';
                    if ($ctxIsRenewal && $ctxEnd && $ctxCycles > 1) {
                        $ctxExpectedStart = Carbon::parse(substr((string) $ctxEnd, 0, 10))->subMonths($ctxCycles)->format('Y-m-d');
                        if (!$ctxStart || substr((string) $ctxStart, 0, 10) > $ctxExpectedStart) {
                            $ctxStart = $ctxExpectedStart;
                        }
                    }

                    $syncPayload = [
                        'user_id'             => $user?->id,
                        'plan_id'             => $user?->plan_id,
                        'client_id'           => $ctx['client_id'] ?? 1,
                        'razorpay_order_id'   => $ctx['razorpay_order_id'] ?? null,
                        'razorpay_payment_id' => $ref,
                        'razorpay_signature'  => $ctx['razorpay_signature'] ?? null,
                        'amount'              => (float)($ctx['amount'] ?? 0),
                        'currency'            => $ctx['currency'] ?? 'INR',
                        'status'              => $ctx['status'] ?? 'paid',
                        'payment_method'      => $ctx['payment_method'] ?? 'Razorpay',
                        'payment_type'        => $ctx['payment_type'] ?? 'renewal',
                        'period_start'        => $ctxStart ? substr((string) $ctxStart, 0, 10) : null,
                        'period_end'          => $ctxEnd ? substr((string) $ctxEnd, 0, 10) : null,
                        'cycles_charged'      => $ctxCycles,
                        'unit_amount'         => isset($ctx['unit_amount']) ? (float) $ctx['unit_amount'] : null,
                        'discount_amount'     => isset($ctx['discount_amount']) ? (float) $ctx['discount_amount'] : 0.0,
                        'anchor_mode'         => $ctx['anchor_mode'] ?? null,
                        'description'         => $ctx['description'] ?? 'Plan Subscription',
                        'gst_type'            => $ctx['gst_type'] ?? null,
                        'gst_rate'            => $ctx['gst_rate'] ?? null,
                        'base_amount'         => $ctx['base_amount'] ?? null,
                        'tax_amount'          => $ctx['tax_amount'] ?? null,
                        'cgst_amount'         => $ctx['cgst_amount'] ?? null,
                        'sgst_amount'         => $ctx['sgst_amount'] ?? null,
                        'igst_amount'         => $ctx['igst_amount'] ?? null,
                        'total_amount'        => $ctx['total_amount'] ?? $ctx['amount'] ?? null,
                        'client_gstin'        => $ctx['client_gstin'] ?? null,
                        'created_at'          => $ctx['created_at'] ?? now(),
                        'updated_at'          => $ctx['updated_at'] ?? now(),
                    ];
                    if (!empty($localTxCols)) {
                        $syncPayload = array_intersect_key($syncPayload, array_flip($localTxCols));
                    }

                    if ($existingLocal) {
                        $existingLocal->update(array_filter([
                            'period_start'    => $syncPayload['period_start'] ?? null,
                            'period_end'      => $syncPayload['period_end'] ?? null,
                            'cycles_charged'  => $syncPayload['cycles_charged'] ?? null,
                            'unit_amount'     => $syncPayload['unit_amount'] ?? null,
                            'discount_amount' => $syncPayload['discount_amount'] ?? null,
                            'anchor_mode'     => $syncPayload['anchor_mode'] ?? null,
                        ], static fn ($v) => $v !== null));
                    } else {
                        Transaction::create($syncPayload);
                    }
                }
                // Return central transactions directly when available (preserves central IDs, cycles_charged, unit_amount, and full period)
                return array_map(function ($ctx) {
                    $item = (array) $ctx;
                    $cyclesCnt = max(1, (int) ($item['cycles_charged'] ?? 1));
                    $rawS = $item['period_start'] ?? ($item['start_date'] ?? null);
                    $rawE = $item['period_end'] ?? ($item['end_date'] ?? null);
                    if ($rawS) {
                        $item['period_start'] = substr((string) $rawS, 0, 10);
                    }
                    if ($rawE) {
                        $item['period_end'] = substr((string) $rawE, 0, 10);
                    }
                    if (strtolower((string) ($item['payment_type'] ?? '')) === 'renewal' && !empty($item['period_end']) && $cyclesCnt > 1) {
                        $expStart = Carbon::parse($item['period_end'])->subMonths($cyclesCnt)->format('Y-m-d');
                        if (empty($item['period_start']) || $item['period_start'] > $expStart) {
                            $item['period_start'] = $expStart;
                        }
                    }
                    return $item;
                }, $centralTransactions);
            } catch (\Throwable $e) {
                Log::warning('Sync central transactions to local failed: ' . $e->getMessage());
            }
        }

        if (!empty($localTransactions)) {
            return $localTransactions;
        }

        if (!empty($centralTransactions)) {
            return $centralTransactions;
        }

        return [];
    }

    /**
     * Get Central Admin Products API URL dynamically.
     */
    public function getAdminApiUrl(): string
    {
        $url = env('ADMIN_PRODUCTS_API_URL') ?: env('TENANT_API_URL');
        if (!empty($url) && !in_array(rtrim((string)$url, '/'), ['http://127.0.0.1:8000/api', 'http://localhost:8000/api'], true)) {
            $cleaned = rtrim((string)$url, '/');
            return preg_replace('#/tenant/?$#i', '', $cleaned);
        }

        $host = request()->getHost();
        if ($host && !in_array($host, ['localhost', '127.0.0.1', '::1'], true) && !str_ends_with($host, '.test')) {
            return 'https://admin-products.fableadtech.com/services/public/api';
        }

        return !empty($url) ? rtrim((string)$url, '/') : 'http://127.0.0.1:8000/api';
    }

    /**
     * Detect domain dynamically via request host.
     */
    public function getDynamicDomain(?User $user = null): string
    {
        // 0. From active resolved tenant context (especially important on central multi-tenant hosts like erp.fableadtech.com)
        if (function_exists('tenant') && !empty(tenant('domain'))) {
            return $this->normalizeDomain((string) tenant('domain'));
        }

        // 1. From active incoming request host when it is a client subdomain (not central/local host)
        $host = request()->getHost();
        if (!empty($host) && !IdentifyTenant::isCentralHost($host) && !str_ends_with($host, '.test')) {
            return $this->normalizeDomain($host);
        }

        // 2. Direct DB lookup on central setups table by current database_name or client email
        try {
            if ($this->isAdminDbConnected()) {
                $currentDb = config('database.connections.mysql.database');
                if (!empty($currentDb)) {
                    $domain = DB::connection('admin_erp')->table('setups')
                        ->where('database_name', $currentDb)
                        ->value('domain');
                    if (!empty($domain)) {
                        return $this->normalizeDomain($domain);
                    }
                }

                if ($user && !empty($user->email)) {
                    $client = DB::connection('admin_erp')->table('clients')
                        ->where('work_email', trim($user->email))
                        ->first();
                    if ($client) {
                        $domain = DB::connection('admin_erp')->table('setups')
                            ->where('client_id', $client->id)
                            ->value('domain');
                        if (!empty($domain)) {
                            return $this->normalizeDomain($domain);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Dynamic domain lookup via admin DB error: ' . $e->getMessage());
        }

        // 3. From config app.url
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        if (!empty($appHost) && !in_array($appHost, ['localhost', '127.0.0.1'], true)) {
            return $this->normalizeDomain($appHost);
        }

        return request()->getHost() ?: 'localhost';
    }

    /**
     * Normalize domain string.
     */
    public function normalizeDomain(string $domain): string
    {
        $clean = strtolower(trim(preg_replace('~^[a-z]+://~i', '', preg_replace('~[/?#].*$~', '', $domain))));
        $clean = preg_replace('#^www\.#i', '', $clean);
        return preg_replace('/:\d+$/', '', $clean);
    }
    /**
     * Get Helpline & Support settings dynamically from admin_products (DB -> HTTP API -> Fallbacks).
     */
    public function getHelplineSettings(bool $fresh = false): array
    {
        if (! $fresh && $this->helplineMemo !== null) {
            return $this->helplineMemo;
        }

        $cacheKey = 'admin_products_helpline_settings';
        $backoffKey = 'admin_products_helpline_settings_backoff';

        if ($fresh) {
            $this->helplineMemo = null;
            try {
                Cache::forget($cacheKey);
                Cache::forget($backoffKey);
            } catch (\Throwable) {
                // Ignore cache errors
            }
        }

        $raw = [];
        $helplineKeys = [
            'helpline_number',
            'whatsapp_support',
            'support_email',
            'monday_friday_timing',
            'saturday_timing',
            'sunday_timing',
            'helpline_active',
            'helpline_whatsapp',
            'helpline_email',
            'mon_fri_timing',
        ];

        // Priority 1: Direct DB lookup on central admin_erp settings table
        try {
            if ($this->isAdminDbConnected()) {
                $dbSettings = DB::connection('admin_erp')
                    ->table('settings')
                    ->whereIn('key', array_merge($helplineKeys, ['company_name']))
                    ->pluck('value', 'key')
                    ->toArray();

                $hasHelplineKey = false;
                foreach ($helplineKeys as $k) {
                    if (array_key_exists($k, $dbSettings) && $dbSettings[$k] !== null && $dbSettings[$k] !== '') {
                        $hasHelplineKey = true;
                        break;
                    }
                }

                if ($hasHelplineKey) {
                    $raw = $dbSettings;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('AdminProductService helpline DB lookup failed: ' . $e->getMessage());
        }

        // Priority 2: HTTP API (GET {ADMIN_API_URL}/helpline) with 60s cache + 30s failure backoff
        if (empty($raw)) {
            $cached = null;
            $inBackoff = false;

            if (! $fresh) {
                try {
                    $cached = Cache::get($cacheKey);
                    $inBackoff = (bool) Cache::get($backoffKey, false);
                } catch (\Throwable) {
                    $cached = null;
                }
            }

            if (is_array($cached) && ! empty($cached)) {
                $raw = $cached;
            } elseif (! $inBackoff) {
                try {
                    $apiUrl = rtrim($this->getAdminApiUrl(), '/');
                    $response = Http::timeout(3)->acceptJson()->get($apiUrl . '/helpline');
                    if ($response->successful()) {
                        $json = $response->json();
                        $payload = is_array($json['data'] ?? null) ? $json['data'] : (is_array($json) ? $json : []);
                        if (! empty($payload)) {
                            $raw = $payload;
                            try {
                                Cache::put($cacheKey, $raw, 60);
                            } catch (\Throwable) {
                                // Ignore cache write failure
                            }
                        } else {
                            try {
                                Cache::put($backoffKey, true, 30);
                            } catch (\Throwable) {
                            }
                        }
                    } else {
                        try {
                            Cache::put($backoffKey, true, 30);
                        } catch (\Throwable) {
                        }
                    }
                } catch (\Throwable $e) {
                    Log::warning('AdminProductService helpline HTTP lookup failed: ' . $e->getMessage());
                    try {
                        Cache::put($backoffKey, true, 30);
                    } catch (\Throwable) {
                    }
                }
            }
        }

        // Priority 3: Fallbacks -> tenant('helpline'), then config('helpline')
        if (empty($raw) && function_exists('tenant')) {
            try {
                $tenantHelpline = tenant('helpline');
                if (is_array($tenantHelpline) && ! empty($tenantHelpline)) {
                    $raw = $tenantHelpline;
                }
            } catch (\Throwable) {
            }
        }

        $normalized = $this->normalizeHelplineSettings(is_array($raw) ? $raw : []);
        $this->helplineMemo = $normalized;

        return $normalized;
    }

    /**
     * Normalize and parse raw helpline settings into consistent display, link, and schedule structures.
     */
    private function normalizeHelplineSettings(array $raw): array
    {
        $fallback = (array) config('helpline', []);

        $activeRaw = $raw['helpline_active'] ?? ($raw['is_active'] ?? ($fallback['is_active'] ?? true));
        $isActive = true;
        if (is_bool($activeRaw)) {
            $isActive = $activeRaw;
        } else {
            $activeStr = strtolower(trim((string) $activeRaw));
            if (in_array($activeStr, ['0', 'false', 'inactive', 'off', 'no'], true)) {
                $isActive = false;
            }
        }

        $phone = trim((string) ($raw['helpline_number'] ?? ($raw['phone'] ?? ($fallback['phone'] ?? '+91 9824734531'))));
        if ($phone === '') {
            $phone = (string) ($fallback['phone'] ?? '+91 9824734531');
        }

        $cleanPhone = preg_replace('/[^\d+]/', '', $phone);
        if (str_starts_with($cleanPhone, '+')) {
            $cleanPhone = '+' . str_replace('+', '', substr($cleanPhone, 1));
        } else {
            $cleanPhone = str_replace('+', '', $cleanPhone);
        }
        $phoneHref = $cleanPhone !== '' ? 'tel:' . $cleanPhone : 'tel:+919824734531';

        $whatsappDisplay = trim((string) (
            $raw['whatsapp_support']
            ?? ($raw['helpline_whatsapp'] ?? ($raw['whatsapp_display'] ?? ($raw['whatsapp'] ?? ($fallback['whatsapp_support'] ?? $phone))))
        ));
        if ($whatsappDisplay === '') {
            $whatsappDisplay = $phone;
        }

        $whatsappDigits = preg_replace('/\D/', '', $whatsappDisplay);
        if (strlen($whatsappDigits) === 10) {
            $whatsappDigits = '91' . $whatsappDigits;
        }

        $email = trim((string) (
            $raw['support_email']
            ?? ($raw['helpline_email'] ?? ($raw['email'] ?? ($fallback['email'] ?? 'info@fableadtechnolabs.com')))
        ));
        if ($email === '') {
            $email = (string) ($fallback['email'] ?? 'info@fableadtechnolabs.com');
        }

        $companyName = trim((string) ($raw['company_name'] ?? ($fallback['company_name'] ?? 'Fablead Developers Technolab')));
        if ($companyName === '') {
            $companyName = 'Fablead Developers Technolab';
        }

        $monFriRaw = trim((string) (
            $raw['monday_friday_timing']
            ?? ($raw['mon_fri_timing'] ?? ($fallback['monday_friday_timing'] ?? '10:00 AM – 6:00 PM'))
        ));
        $satRaw = trim((string) ($raw['saturday_timing'] ?? ($fallback['saturday_timing'] ?? '10:00 AM – 1:00 PM')));
        $sunRaw = trim((string) ($raw['sunday_timing'] ?? ($fallback['sunday_timing'] ?? 'Closed')));

        $monFriSchedule = array_merge([
            'label' => 'Monday – Friday',
            'short_label' => 'Mon–Fri',
        ], $this->parseHelplineTiming($monFriRaw !== '' ? $monFriRaw : '10:00 AM – 6:00 PM'));

        $satSchedule = array_merge([
            'label' => 'Saturday',
            'short_label' => 'Sat',
        ], $this->parseHelplineTiming($satRaw !== '' ? $satRaw : '10:00 AM – 1:00 PM'));

        $sunSchedule = array_merge([
            'label' => 'Sunday',
            'short_label' => 'Sun',
        ], $this->parseHelplineTiming($sunRaw !== '' ? $sunRaw : 'Closed'));

        return [
            'is_active' => $isActive,
            'helpline_active' => $isActive ? '1' : '0',
            'timezone' => 'Asia/Kolkata',
            'timezone_label' => 'IST',
            'company_name' => $companyName,
            'phone' => $phone,
            'helpline_number' => $phone,
            'phone_href' => $phoneHref,
            'whatsapp_display' => $whatsappDisplay,
            'whatsapp_support' => $whatsappDisplay,
            'whatsapp' => $whatsappDigits,
            'email' => $email,
            'support_email' => $email,
            'monday_friday_timing' => $monFriSchedule['time_text'],
            'saturday_timing' => $satSchedule['time_text'],
            'sunday_timing' => $sunSchedule['time_text'],
            'mon_fri_short' => $monFriSchedule['short_time'],
            'saturday_short' => $satSchedule['short_time'],
            'sunday_short' => $sunSchedule['short_time'],
            'schedule' => [
                'mon_fri' => $monFriSchedule,
                'saturday' => $satSchedule,
                'sunday' => $sunSchedule,
            ],
        ];
    }

    /**
     * Parse a helpline timing string (e.g. "Closed", "10:00 AM – 6:00 PM", "9:30 AM - 7:00 PM", "10 AM to 5 PM").
     */
    private function parseHelplineTiming(string $timing): array
    {
        $clean = trim(preg_replace('/\s+/u', ' ', $timing));
        $lower = strtolower($clean);

        if ($clean === '' || in_array($lower, ['closed', 'close', 'off', 'holiday', 'unavailable', 'n/a'], true)) {
            return [
                'time_text' => 'Closed',
                'short_time' => 'Closed',
                'start_minutes' => null,
                'end_minutes' => null,
                'start_text' => null,
                'end_text' => null,
                'is_closed' => true,
            ];
        }

        $parts = preg_split('/\s*(?:–|—|-|\bto\b)\s*/iu', $clean, 2);
        if (is_array($parts) && count($parts) === 2) {
            $start = $this->parseTimeTokenToMinutes($parts[0]);
            $end = $this->parseTimeTokenToMinutes($parts[1]);

            if ($start !== null && $end !== null) {
                $startText = $this->formatMinutesLabel($start, false);
                $endText = $this->formatMinutesLabel($end, false);
                $startShort = $this->formatMinutesLabel($start, true);
                $endShort = $this->formatMinutesLabel($end, true);

                return [
                    'time_text' => $startText . ' – ' . $endText,
                    'short_time' => $startShort . ' – ' . $endShort,
                    'start_minutes' => $start,
                    'end_minutes' => $end,
                    'start_text' => $startText,
                    'end_text' => $endText,
                    'is_closed' => false,
                ];
            }
        }

        return [
            'time_text' => $clean,
            'short_time' => $clean,
            'start_minutes' => null,
            'end_minutes' => null,
            'start_text' => null,
            'end_text' => null,
            'is_closed' => false,
        ];
    }

    /**
     * Convert a time token like "10:00 AM", "9:30 am", "10 AM", or "18:00" into minutes since midnight.
     */
    private function parseTimeTokenToMinutes(string $token): ?int
    {
        $token = trim($token);
        if (! preg_match('/^(\d{1,2})(?::(\d{2}))?\s*(AM|PM)?$/i', $token, $m)) {
            return null;
        }

        $hour = (int) $m[1];
        $minute = isset($m[2]) && $m[2] !== '' ? (int) $m[2] : 0;
        $meridiem = isset($m[3]) ? strtoupper($m[3]) : '';

        if ($minute < 0 || $minute > 59) {
            return null;
        }

        if ($meridiem !== '') {
            if ($hour < 1 || $hour > 12) {
                return null;
            }
            if ($meridiem === 'AM') {
                $hour = ($hour === 12) ? 0 : $hour;
            } else {
                $hour = ($hour === 12) ? 12 : ($hour + 12);
            }
        } elseif ($hour < 0 || $hour > 23) {
            return null;
        }

        return ($hour * 60) + $minute;
    }

    /**
     * Format minutes since midnight to "10:00 AM" (or "10 AM" when $short is true and minutes == 0).
     */
    private function formatMinutesLabel(int $minutes, bool $short = false): string
    {
        $hour24 = intdiv($minutes, 60) % 24;
        $min = $minutes % 60;
        $meridiem = $hour24 >= 12 ? 'PM' : 'AM';
        $hour12 = $hour24 % 12;
        if ($hour12 === 0) {
            $hour12 = 12;
        }

        if ($short && $min === 0) {
            return $hour12 . ' ' . $meridiem;
        }

        return sprintf('%d:%02d %s', $hour12, $min, $meridiem);
    }

    /**
     * Check whether direct admin_erp connection is configured and reachable.
     */
    private function isAdminDbConnected(): bool
    {
        if (! config('database.connections.admin_erp')) {
            return false;
        }

        try {
            DB::connection('admin_erp')->getPdo();
            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
