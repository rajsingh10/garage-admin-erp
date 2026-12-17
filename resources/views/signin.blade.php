<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Fablead Inventory-Billing Software">
    <meta name="keywords"
        content="inventory management, billing system, invoice generator, purchase orders, inventory control, POS system, admin dashboard">
    <meta name="author" content="Fablead Developers Technolab">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ image_path('admin/assets/img/favicon1.png') }}">

    <link rel="stylesheet" href="{{ image_path('admin/assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ image_path('admin/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ image_path('admin/assets/plugins/fontawesome/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ image_path('admin/assets/css/style.css') }}">
    <!-- <style>
        /* .logo-img {
            margin-left: 9rem;
        } */

        .company-title {
            font-weight: 800;
            font-size: 24px;
            /* color: #2c3e50; */
            /* dark professional color */
            text-align: center;
            /* letter-spacing: 1px; */
        }

        .btn-login {
            background: #2c3e50;
            /* match title color */
            border: none;
            color: #fff;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 6px;
            transition: 0.3s ease;
        }

        .btn-login:hover {
            background: #1a242f;
        }


        @media screen and (max-width: 768px) {
            .login-wrapper .login-content {
                width: 90% !important;
            }

            .logo-img {
                margin-left: 0 !important;
            }
        }
    </style> -->
    <style>
        :root {
            --auth-primary: #F7933A;
            --auth-primary-dark: #ea7417;
            --auth-secondary: #1F2937;
            --auth-muted: #667085;
            --auth-border: #d9dee8;
            --auth-bg: #f7f8fb;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body.account-page {
            height: 100%;
        }

        body.account-page {
            position: relative;
            display: flex;
            flex-direction: column;
            margin: 0;
            height: 100vh;
            height: 100dvh;
            padding: clamp(10px, 2.4vh, 24px) 20px clamp(8px, 1.7vh, 16px);
            overflow: hidden;
            color: var(--auth-secondary);
            font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
            background:
                radial-gradient(circle at 0% 68%, rgba(247, 147, 58, .10) 0 0, transparent 168px),
                radial-gradient(circle at 100% 78%, rgba(247, 147, 58, .12) 0 0, transparent 198px),
                linear-gradient(135deg, #ffffff 0%, #f6f8fb 46%, #ffffff 100%);
        }

        body.account-page::before,
        body.account-page::after {
            content: "";
            position: fixed;
            pointer-events: none;
            z-index: 0;
            opacity: .24;
        }

        body.account-page::before {
            top: -88px;
            left: -82px;
            width: 360px;
            height: 255px;
            border-radius: 0 0 100% 0;
            background: repeating-radial-gradient(ellipse at 0% 0%, transparent 0 13px, rgba(247, 147, 58, .55) 14px 15px, transparent 16px 24px);
        }

        body.account-page::after {
            right: -92px;
            bottom: -78px;
            width: 380px;
            height: 260px;
            border-radius: 100% 0 0 0;
            background: repeating-radial-gradient(ellipse at 100% 100%, transparent 0 13px, rgba(247, 147, 58, .52) 14px 15px, transparent 16px 24px);
        }

        .main-wrapper {
            position: relative;
            z-index: 1;
            flex: 1 1 auto;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .account-content,
        .login-wrapper {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .login-wrapper .login-content {
            width: min(100%, 550px);
        }

        .login-userset {
            position: relative;
            width: min(100%, 550px);
            max-height: calc(100vh - 58px);
            max-height: calc(100dvh - 58px);
            padding: clamp(18px, 3vh, 25px) clamp(28px, 7vw, 50px);
            border: 0;
            border-radius: 22px;
            background: rgba(255, 255, 255, .92);
            /* box-shadow: 0 24px 60px rgba(31, 41, 55, .13); */
            backdrop-filter: blur(16px);
        }

        .login-userset::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 50%;
            width: 92px;
            height: 4px;
            border-radius: 0 0 999px 999px;
            transform: translateX(-50%);
            background: var(--auth-primary);
        }

        .login-logo {
            display: flex;
            justify-content: center;
            margin: 0 0 clamp(10px, 1.9vh, 18px);
            text-align: center;
        }

        .login-logo .logo-img {
            display: block;
            width: clamp(104px, 16vw, 132px);
            max-width: 70%;
            max-height: clamp(62px, 11vh, 82px);
            object-fit: contain;
            margin: 0 auto !important;
        }

        .login-userheading {
            margin-bottom: clamp(16px, 2.8vh, 24px);
            text-align: center;
        }

        .login-userheading h3 {
            margin: 0 0 clamp(5px, 1vh, 8px);
            color: var(--auth-secondary);
            font-size: clamp(24px, 3.8vh, 30px);
            line-height: 1.18;
            font-weight: 700;
            letter-spacing: 0;
        }

        .login-userheading h3 span {
            color: var(--auth-primary);
        }

        .login-userheading h4 {
            margin: 0;
            color: var(--auth-muted);
            font-size: clamp(13px, 1.9vh, 15px);
            line-height: 1.55;
            font-weight: 400;
        }

        .form-login {
            margin-bottom: clamp(12px, 2vh, 17px);
        }

        .form-login label {
            display: block;
            margin-bottom: clamp(5px, 1vh, 8px);
            color: #111827;
            font-size: 14px;
            font-weight: 500;
        }

        .form-addons,
        .pass-group {
            position: relative;
            display: flex;
            align-items: center;
            min-height: clamp(42px, 6.3vh, 48px);
            border: 1px solid var(--auth-border);
            border-radius: 9px;
            background: #fff;
            overflow: hidden;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .form-addons:focus-within,
        .pass-group:focus-within {
            border-color: rgba(247, 147, 58, .78);
            box-shadow: 0 0 0 4px rgba(247, 147, 58, .14);
        }

        .form-addons::before,
        .pass-group::before {
            content: "";
            align-self: stretch;
            width: 56px;
            flex: 0 0 56px;
            border-right: 0;
            background: #fff;
        }

        .form-addons::after,
        .pass-group::after {
            position: absolute;
            left: 19px;
            z-index: 2;
            color: var(--auth-primary);
            font-family: "Font Awesome 5 Free";
            font-size: 16px;
            font-weight: 900;
            line-height: 1;
        }

        .form-addons::after {
            content: "\f0e0";
        }

        .pass-group::after {
            content: "\f023";
        }

        .form-addons input,
        .pass-group input {
            width: 100%;
            height: clamp(42px, 6.3vh, 48px);
            min-width: 0;
            padding: 0 18px 0 8px;
            border: 0;
            outline: 0;
            color: var(--auth-secondary);
            font-size: 15px;
            background: transparent;
        }

        .form-addons input::placeholder,
        .pass-group input::placeholder {
            color: #7a8597;
        }

        .form-addons img {
            display: none;
        }

        /* .pass-group .toggle-password {
            position: static;
            flex: 0 0 48px;
            color: #8a94a6;
            cursor: pointer;
            text-align: center;
            transition: color .2s ease;
        } */
        .pass-group .toggle-password {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            min-width: 48px;
            height: 48px;
            color: #8a94a6;
            cursor: pointer;
            line-height: 1;
        }

        .pass-group .toggle-password:hover {
            color: var(--auth-primary);
        }

        .signin-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-top: -1px;
            margin-bottom: clamp(14px, 2.5vh, 21px);
        }

        .remember-login {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--auth-secondary);
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            cursor: pointer;
        }

        .remember-login input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: var(--auth-primary);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--auth-primary-dark);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: color .2s ease;
        }

        .forgot-link:hover,
        .forgot-link:focus {
            color: var(--auth-primary);
            text-decoration: none;
        }

        .btn-login {
            width: 100%;
            min-height: clamp(42px, 6.5vh, 48px);
            border: 0;
            border-radius: 30px;
            color: #fff;
            background: linear-gradient(135deg, #ff9b45 0%, var(--auth-primary) 54%, #f47d23 100%);
            box-shadow: 0 13px 26px rgba(247, 147, 58, .30);
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0;
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .btn-login:hover,
        .btn-login:focus {
            color: #fff;
            transform: translateY(-1px);
            filter: saturate(1.04);
            box-shadow: 0 16px 30px rgba(247, 147, 58, .36);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .signin-arrow {
            margin-left: 12px;
            font-weight: 500;
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 24px;
            margin: clamp(15px, 2.5vh, 22px) 0 clamp(10px, 1.8vh, 14px);
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
        }

        .login-divider::before,
        .login-divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e2e7ef;
        }

        #faceLoginBtn {
            width: 100% !important;
            min-height: clamp(42px, 6.3vh, 48px);
            border: 1px solid #e2e7ef !important;
            border-radius: 999px !important;
            background: #fff !important;
            color: var(--auth-secondary) !important;
            box-shadow: 0 8px 22px rgba(31, 41, 55, .07);
            font-size: 14px !important;
            font-weight: 700 !important;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease, color .2s ease;
        }

        #faceLoginBtn i {
            color: var(--auth-primary);
            font-size: 15px !important;
        }

        #faceLoginBtn:hover,
        #faceLoginBtn:focus {
            border-color: rgba(247, 147, 58, .55) !important;
            color: var(--auth-primary-dark) !important;
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(31, 41, 55, .10);
        }

        #loginMessage,
        #faceLoginMessage {
            text-align: center;
            font-size: 13px;
            font-weight: 500;
        }

        .login-footer {
            position: relative;
            z-index: 1;
            flex: 0 0 auto;
            padding-top: clamp(6px, 1.4vh, 12px);
            text-align: center;
            color: #667085;
        }

        .login-footer h1 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .login-footer a {
            color: inherit;
            text-decoration: none;
        }

        .login-footer h1:not(.login-footer-title) {
            display: none;
        }

        @media screen and (max-width: 768px) {
            body.account-page {
                padding: 12px 14px 10px;
            }

            .main-wrapper {
                min-height: 0;
            }

            .login-wrapper .login-content {
                width: 100% !important;
            }

            .login-userset {
                padding: 18px 22px;
                border-radius: 20px;
            }

            .login-logo .logo-img {
                width: 112px;
                max-width: 72%;
            }

            .login-userheading h3 {
                font-size: 28px;
            }

            .signin-options {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }
        }

        @media screen and (max-width: 420px) {
            .login-userset {
                padding: 16px 16px;
            }

            .login-userheading h3 {
                font-size: 26px;
            }

            .login-userheading h4 {
                font-size: 14px;
            }
        }

        @media screen and (max-height: 680px) {
            body.account-page {
                padding-top: 8px;
                padding-bottom: 6px;
            }

            .login-userset {
                padding-top: 16px;
                padding-bottom: 16px;
                border-radius: 18px;
            }

            .login-logo {
                margin-bottom: 8px;
            }

            .login-logo .logo-img {
                width: 98px;
                max-height: 58px;
            }

            .login-userheading {
                margin-bottom: 12px;
            }

            .login-userheading h3 {
                font-size: 23px;
                margin-bottom: 4px;
            }

            .login-userheading h4 {
                font-size: 12px;
            }

            .form-login {
                margin-bottom: 10px;
            }

            .form-addons,
            .pass-group {
                min-height: 40px;
            }

            .form-addons input,
            .pass-group input {
                height: 40px;
            }

            .signin-options {
                margin-bottom: 12px;
            }

            .btn-login,
            #faceLoginBtn {
                min-height: 40px;
            }

            .login-divider {
                margin: 12px 0 8px;
            }

            .login-footer h1 {
                font-size: 12px;
            }
        }
        .btn-close-custom {
            background: transparent;
            border: none;
            color: #ea5455;
            font-size: 22px;
            cursor: pointer;
            padding: 0;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-close-custom:hover {
            color: #c82333;
        }
    </style>
</head>
@php
    use App\Models\Setting;
    $settings = Setting::first();
@endphp

<body class="account-page">

    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper">
                <!-- <div class="login-content"> -->
                    <div class="login-userset">
                        <div class="login-logo">
                            <img src="{{ isset($settings) && $settings->logo ? image_path('storage/' . $settings->logo) : 'https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp' }}"
                                alt="img" class="logo-img">

                        </div>
                        {{-- <div class="login-logo text-center mb-4">
                            <h2 class="company-title">Champion Auto Care &amp; Car Spa</h2>
                        </div> --}}
                        <div class="login-userheading">
                            <h3>Welcome <span>Back</span></h3>
                            <h4>Please sign in to your account to continue</h4>
                        </div>
                        <form id="loginForm">
                            <div class="form-login">
                                <label>Username</label>
                                <div class="form-addons">
                                    <input type="text" id="username" name="username" placeholder="Enter your username" autocomplete="username">
                                    <img src="{{ image_path('admin/assets/img/icons/mail.svg') }}"
                                        alt="img">
                                </div>
                                <small id="usernameError" class="text-danger"></small>
                            </div>

                            <div class="form-login">
                                <label>Password</label>
                                <div class="pass-group">
                                    <input type="password" id="password" class="pass-input"
                                        placeholder="Enter your password">
                                    <span class="fas toggle-password fa-eye-slash"></span>
                                </div>
                                <small id="passwordError" class="text-danger"></small>
                            </div>
                            <div class="signin-options">
                                <label class="remember-login">
                                    <input type="checkbox" id="remember">
                                    <span>Remember me</span>
                                </label>
                            </div>

                            <div class="form-login">
                                <div class="alreadyuser">
                                    <!-- <h4><a href="forgetpassword.html" class="hover-a">Forgot Password?</a></h4> -->
                                </div>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Sign In <i class="fas fa-sign-in-alt"></i></button>
                            </div>

                            <div id="loginMessage" class="text-danger"></div>
                        </form>

                        <div class="mt-3 d-flex justify-content-center justify-content-sm-between align-items-center flex-wrap gap-1 text-center" style="font-size: 11px; color: #64748b;">
                            <a href="{{ route('legal.refund') }}" class="legal-policy-modal-link" data-policy-title="No Refund &amp; Cancellation Policy" style="color: #64748b; text-decoration: none; white-space: nowrap;">No Refund &amp; Cancellation Policy</a>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('legal.terms') }}" class="legal-policy-modal-link" data-policy-title="Terms &amp; Conditions" style="color: #64748b; text-decoration: none; white-space: nowrap;">Terms &amp; Conditions</a>
                                <span>|</span>
                                <a href="{{ route('legal.privacy') }}" class="legal-policy-modal-link" data-policy-title="Privacy Policy" style="color: #64748b; text-decoration: none; white-space: nowrap;">Privacy Policy</a>
                            </div>
                        </div>

                        @php
                            $loginHelpline = helpline_settings();
                            $loginPhoneHref = str_starts_with((string) ($loginHelpline['phone_href'] ?? ''), 'tel:')
                                ? $loginHelpline['phone_href']
                                : 'tel:' . ($loginHelpline['phone_href'] ?? '+919824734531');
                        @endphp
                        @if ($loginHelpline['is_active'] ?? true)
                            <div class="mt-3" style="background: #fff8f2; border: 1px dashed #fed7aa; border-radius: 12px; padding: 10px 14px; font-size: 12.5px; color: #334155;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-1">
                                    <span style="font-weight: 700; color: #ea580c;">
                                        <i class="fas fa-headset me-1"></i> Helpline Support
                                    </span>
                                    <a href="{{ $loginPhoneHref }}" style="font-weight: 700; color: #1b2850; text-decoration: none;">
                                        <i class="fas fa-phone-alt me-1" style="color: #f97316; font-size: 11px;"></i>{{ $loginHelpline['phone'] ?? '+91 9824734531' }}
                                    </a>
                                </div>
                                <div style="font-size: 11.5px; color: #64748b; line-height: 1.4;">
                                    <strong>Mon–Fri:</strong> {{ $loginHelpline['schedule']['mon_fri']['time_text'] ?? ($loginHelpline['monday_friday_timing'] ?? '10:00 AM – 6:00 PM') }}
                                    <span class="mx-1">|</span>
                                    <strong>Sat:</strong> {{ $loginHelpline['schedule']['saturday']['time_text'] ?? ($loginHelpline['saturday_timing'] ?? '10:00 AM – 1:00 PM') }}
                                </div>
                            </div>
                        @endif

                        {{-- OR divider --}}
                        <!-- <div class="d-flex align-items-center my-3">
                            <hr style="flex:1; border-color:#ccc;">
                            <span style="padding:0 12px; color:#aaa; font-size:13px; font-weight:500;">or continue with</span>
                            <hr style="flex:1; border-color:#ccc;">
                        </div> -->

                        {{-- Login with Face button --}}
                        <!-- <button id="faceLoginBtn" type="button" style="
                            width:100%; padding:12px; border:2px solid #ff9f43; background:#fff;
                            color:#ff9f43; font-weight:600; font-size:15px; border-radius:6px;
                            cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;
                            transition:background 0.2s, color 0.2s;">
                            <i class="fa fa-camera"></i> Login with Face
                        </button> -->

                    </div>
                <!-- </div> -->
                <!-- <div class="login-img">
                    <img src="admin/assets/img/login.jpg" alt="img">
                </div> -->
            </div>
        </div>
    </div>
    <footer style="text-align: center; padding: 10px 0; background-color: #f4f4f4; height: 50px;">
        <h1 style="font-size: 14px; font-weight: 600;">© <?= date('Y') ?> Copyright - Fablead Developers Technolab</h1>
    </footer>

    <script src="{{ image_path('admin/assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ image_path('admin/assets/js/feather.min.js') }}"></script>
    <script src="{{ image_path('admin/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ image_path('admin/assets/js/script.js') }}"></script>

    {{-- ===================== FACE LOGIN MODAL ===================== --}}
    <div class="modal fade" id="faceLoginModal" tabindex="-1" aria-labelledby="faceLoginModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
            <div class="modal-content" style="border-radius:12px; overflow:hidden; border:none;">

                {{-- Header --}}
                <div class="modal-header" style="background:#fff; border-bottom:1px solid #eee; padding:16px 20px;">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="faceLoginModalLabel" style="font-weight:700; font-size:16px; color:#1a2b4a;">
                        <i class="fa fa-camera" style="color:#4a90e2;"></i> Face Recognition Login
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="stopFaceLoginCamera()"><i class="fas fa-times"></i></button>
                </div>

                {{-- Body --}}
                <div class="modal-body" style="padding:28px 24px; text-align:center; background:#fff;">
                    {{-- Circular viewfinder --}}
                    <div style="position:relative; width:260px; height:260px; margin:0 auto 20px;">
                        {{-- Outer circle with shadow --}}
                        <div style="
                            position:absolute; inset:0; border-radius:50%;
                            background:#f0f0f0;
                            box-shadow: inset 0 2px 12px rgba(0,0,0,0.08), 0 4px 20px rgba(0,0,0,0.1);
                            overflow:hidden;">
                            <video id="login-face-video" autoplay playsinline muted
                                style="width:100%; height:100%; object-fit:cover; display:block; border-radius:50%;"></video>
                        </div>
                        {{-- Overlay canvas for face detection drawing --}}
                        <canvas id="login-face-canvas" style="
                            position:absolute; inset:0; border-radius:50%;
                            pointer-events:none;"></canvas>
                    </div>

                    {{-- Status bar --}}
                    <div style="
                        background:#f8f9fa; border-radius:8px; padding:10px 16px;
                        display:flex; align-items:center; justify-content:center; gap:8px;">
                        <span id="login-camera-spinner" style="display:none;">
                            <i class="fa fa-spinner fa-spin" style="color:#4a90e2;"></i>
                        </span>
                        <span id="login-camera-message" style="font-size:13px; color:#555;">
                            Initializing AI models…
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
    {{-- ============================================================ --}}

    {{-- face-api.js (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    {{-- Face login handler --}}
    <script src="{{ image_path('admin/assets/js/face-login.js') }}"></script>
    <script>
        $(document).ready(function() {
            window.performAppLogin = function() {
                // Get input values
                let username = ($("#username").val() || $("#email").val() || "").trim();
                let password = $("#password").val().trim();

                // Reset error messages
                $("#usernameError").text("");
                $("#emailError").text("");
                $("#passwordError").text("");
                $("#loginMessage").text("");

                // Basic validation
                if (username === "") {
                    $("#usernameError").text("Username is required.");
                    return;
                }
                if (password === "") {
                    $("#passwordError").text("Password is required.");
                    return;
                }

                // Get submit button
                let $submitBtn = $("#loginForm button[type='submit']");
                let originalContent = $submitBtn.html();

                // Show spinner and disable button
                $submitBtn.html(
                        '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Logging in...'
                    )
                    .prop("disabled", true);

                // AJAX request
                $.ajax({
                    url: "/", // Laravel API route
                    type: "POST",
                    dataType: "json",
                    data: {
                        username: username,
                        email: username,
                        password: password,
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        if (response.status || response.token || response.redirect) {
                            if (response.token) {
                                localStorage.setItem("authToken", response.token);
                                localStorage.setItem("token", response.token);
                            }

                            if (response.user) {
                                let selectedId = response.user.id;
                                if (response.user.role === 'sub-admin') {
                                    selectedId = response.user.id;
                                } else if (response.user.branch_id != null) {
                                    selectedId = response.user.branch_id;
                                }
                                localStorage.setItem('selectedSubAdminId', selectedId);
                            }

                            // Store flag for one-time popup only if enabled for role
                            if (response.showAppointments) {
                                sessionStorage.setItem("showAppointments", "1");
                            } else {
                                sessionStorage.removeItem("showAppointments");
                            }

                            window.location.href = response.redirect || "/dashboard";
                        } else if (response.error) {
                            $("#loginMessage").text(response.error);
                            $submitBtn.html(originalContent).prop("disabled", false);
                        } else {
                            window.location.href = response.redirect || "/dashboard";
                        }
                    },
                    error: function(xhr) {
                        let res = xhr.responseJSON;
                        let errorMessage = res?.error || res?.message || "Invalid credentials. Please try again.";
                        if (res?.is_expired || (errorMessage && errorMessage.toLowerCase().includes('expired'))) {
                            if (typeof showExpiredPlanModal === 'function') {
                                showExpiredPlanModal(res || { error: errorMessage });
                            } else {
                                $("#loginMessage").text(errorMessage);
                            }
                        } else {
                            $("#loginMessage").text(errorMessage);
                        }
                    },
                    complete: function() {
                        // Reset button
                        $submitBtn.html(originalContent).prop("disabled", false);
                    }
                });
            };

            $("#loginForm").submit(function(e) {
                e.preventDefault(); // Prevent default form submission
                window.performAppLogin();
            });
        });
    </script>

    {{-- Expired Subscription Plan Modal + Razorpay Renewal --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div class="modal fade" id="expiredPlanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
            <div class="modal-content border-0" style="border-radius: 20px; padding: 28px 24px 24px; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.25);">
                <button type="button" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; top: 16px; right: 16px; width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; border: none; outline: none; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 14px; cursor: pointer; transition: all 0.2s ease; z-index: 10; box-shadow: none;">
                    <i class="fas fa-times"></i>
                </button>

                <div class="modal-body p-0 text-center">
                    <div style="width: 58px; height: 58px; border-radius: 50%; background: #ff5252; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: 800; margin: 0 auto 16px; box-shadow: 0 8px 20px rgba(255, 82, 82, 0.35);">
                        !
                    </div>

                    <h3 style="font-size: 22px; font-weight: 800; color: #1e293b; margin-bottom: 12px; font-family: 'Outfit', sans-serif;">
                        Subscription Plan Expired
                    </h3>

                    <p id="expiredModalMsg" style="font-size: 14px; color: #64748b; margin-bottom: 20px; line-height: 1.5;">
                        Your subscription plan has expired. Please renew your plan to continue using the system.
                    </p>

                    <div style="background: #f8fafc; border-left: 4px solid #ef4444; border-radius: 12px; padding: 14px 18px; margin-bottom: 22px; text-align: left;">
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 14px;">
                            <span style="color: #475569; font-weight: 500;">Plan:</span>
                            <strong id="expiredModalPlanName" style="color: #ef4444; font-weight: 700;">Starter</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 14px;">
                            <span style="color: #475569; font-weight: 500;">Expires On:</span>
                            <strong id="expiredModalEndDate" style="color: #ef4444; font-weight: 700;">N/A</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" style="font-size: 14px;">
                            <span style="color: #475569; font-weight: 500;">Status:</span>
                            <span class="badge bg-danger">Expired</span>
                        </div>
                        <div id="expiredModalCycleWrap" class="mt-2 pt-2 border-top" style="font-size: 13px;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span style="color: #475569; font-weight: 500;">Renewal Amount:</span>
                                <strong id="expiredModalRenewalAmount" style="color: #ef4444; font-weight: 700;">-</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; padding: 6px 10px; margin-top: 6px; font-size: 12px;">
                                <span style="color: #9a3412; font-weight: 600;"><i class="fas fa-calculator me-1"></i> Duration &amp; Math:</span>
                                <strong id="expiredModalMath" style="color: #c2410c;">-</strong>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="expiredModalRenewBtn" class="btn w-100 text-white fw-bold py-2.5 mb-3" style="background: linear-gradient(135deg, #f97316, #ea580c); border: none; border-radius: 10px; font-size: 15px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35);">
                        <i class="fas fa-sync-alt me-2"></i> <span id="expiredModalRenewBtnText">Renew Plan Now</span>
                    </button>

                    @php
                        $modalHelpline = helpline_settings();
                    @endphp
                    @if ($modalHelpline['is_active'] ?? true)
                    <div style="text-align: left; background: #fff5f5; border-radius: 12px; padding: 14px 16px; border: 1px dashed #fca5a5;">
                        <h5 style="color: #f97316; font-size: 15px; font-weight: 700; margin-bottom: 10px;">
                            Contact us to Renew:
                        </h5>
                        <p style="font-size: 14px; color: #334155; margin-bottom: 8px; font-weight: 600;">
                            <i class="fas fa-phone me-2" style="color: #f97316;"></i> {{ $modalHelpline['phone'] ?? '+91 9824734531' }}
                        </p>
                        <p style="font-size: 14px; color: #334155; margin-bottom: 8px; font-weight: 600;">
                            <i class="fas fa-envelope me-2" style="color: #f97316;"></i> {{ $modalHelpline['email'] ?? 'info@fableadtechnolabs.com' }}
                        </p>
                        <p style="font-size: 12px; color: #64748b; margin-bottom: 0; font-weight: 500;">
                            <i class="far fa-clock me-2" style="color: #f97316;"></i> Mon–Fri: {{ $modalHelpline['schedule']['mon_fri']['time_text'] ?? '10:00 AM – 6:00 PM' }} | Sat: {{ $modalHelpline['schedule']['saturday']['time_text'] ?? '10:00 AM – 1:00 PM' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        window.expiredPlanData = {
            email: '',
            username: '',
            password: '',
            plan_name: 'Starter',
            end_date: '',
            renewal_amount: 0,
            cycles: 1,
            billing_cycle: 'Monthly',
            razorpay_key_id: '',
            user_name: '',
            user_mobile: '',
            suggested_end_date: ''
        };

        function showExpiredPlanModal(messageOrPayload, planName, endDate, renewalSchedule) {
            var data = (messageOrPayload && typeof messageOrPayload === 'object' && !Array.isArray(messageOrPayload))
                ? messageOrPayload
                : { error: messageOrPayload, plan_name: planName, end_date: endDate, renewal_schedule: renewalSchedule };

            var msg = data.error || data.message || '';
            var resolvedPlanName = data.plan_name || planName || '';
            var resolvedEndDate = data.end_date || data.expiry_date || endDate || '';
            var schedule = data.renewal_schedule || renewalSchedule || null;

            var inputUsername = ($('#username').val() || $('#email').val() || $('input[name="username"]').val() || $('input[name="email"]').val() || '').trim();
            var inputPassword = ($('#password').val() || '').trim();

            window.expiredPlanData.username = data.username || inputUsername;
            window.expiredPlanData.email = data.user_email || data.email || '';
            window.expiredPlanData.password = inputPassword;
            window.expiredPlanData.plan_name = (resolvedPlanName && resolvedPlanName !== 'null' && resolvedPlanName !== 'undefined') ? resolvedPlanName : 'Starter';
            window.expiredPlanData.end_date = (resolvedEndDate && resolvedEndDate !== 'null' && resolvedEndDate !== 'undefined') ? resolvedEndDate : 'N/A';
            window.expiredPlanData.billing_cycle = data.billing_cycle || 'Monthly';
            if (data.razorpay_key_id) {
                window.expiredPlanData.razorpay_key_id = data.razorpay_key_id;
            }
            window.expiredPlanData.user_name = data.user_name || '';
            window.expiredPlanData.user_mobile = data.user_mobile || '';

            if (msg) { $("#expiredModalMsg").text(msg); }
            $("#expiredModalPlanName").text(window.expiredPlanData.plan_name);
            $("#expiredModalEndDate").text(window.expiredPlanData.end_date);

            if (schedule && typeof schedule === 'object') {
                var totalCycles = parseInt(schedule.total_cycles || 1, 10);
                var unitPrice = parseFloat(schedule.unit_renewal_price || 0);
                var baseAmount = parseFloat(schedule.expected_base_amount || (unitPrice * totalCycles));
                var gstAmount = parseFloat(schedule.gst_amount || 0);
                var gstRate = parseFloat(schedule.gst_rate || 0);
                var totalAmount = parseFloat(schedule.total_renewal_amount || (baseAmount + gstAmount));
                var formattedTotal = '₹' + totalAmount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                var formattedBase = '₹' + baseAmount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                var formattedGst = '₹' + gstAmount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                var formattedUnit = '₹' + unitPrice.toLocaleString('en-IN', { maximumFractionDigits: 2 });
                var cycleLabel = totalCycles + ' Month' + (totalCycles > 1 ? 's' : '');
                $("#expiredModalRenewalAmount").text(formattedTotal);
                if (gstAmount > 0) {
                    $("#expiredModalMath").text(formattedUnit + ' × ' + cycleLabel + ' = ' + formattedBase + ' + ' + gstRate + '% GST (' + formattedGst + ')');
                } else {
                    $("#expiredModalMath").text(formattedUnit + ' × ' + cycleLabel + ' = ' + formattedTotal);
                }
                $("#expiredModalRenewBtnText").text('Renew Plan Now (' + formattedTotal + ')');
                $("#expiredModalCycleWrap").removeClass('d-none');
                $("#expiredModalRenewBtn").data('amount', totalAmount).data('cycles', totalCycles)
                    .data('periodStart', (schedule && schedule.previous_end_date) ? schedule.previous_end_date : '')
                    .data('periodEnd', (schedule && schedule.suggested_end_date) ? schedule.suggested_end_date : '');
                window.expiredPlanData.renewal_amount = totalAmount;
                window.expiredPlanData.unit_renewal_price = unitPrice;
                window.expiredPlanData.cycles = totalCycles;
                window.expiredPlanData.suggested_end_date = schedule.suggested_end_date || '';
            } else if (parseFloat(data.renewal_amount || 0) > 0) {
                var fallbackAmount = parseFloat(data.renewal_amount);
                var formattedFallback = '₹' + fallbackAmount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                $("#expiredModalRenewalAmount").text(formattedFallback);
                $("#expiredModalMath").text(formattedFallback);
                $("#expiredModalRenewBtnText").text('Renew Plan Now (' + formattedFallback + ')');
                $("#expiredModalCycleWrap").removeClass('d-none');
                $("#expiredModalRenewBtn").removeClass('d-none').data('amount', fallbackAmount).data('cycles', 1);
                window.expiredPlanData.renewal_amount = fallbackAmount;
                window.expiredPlanData.cycles = 1;
                window.expiredPlanData.suggested_end_date = '';
            } else {
                $("#expiredModalRenewalAmount").text('-');
                $("#expiredModalMath").text('-');
                $("#expiredModalRenewBtnText").text('Renew Plan Now');
                $("#expiredModalRenewBtn").data('amount', 0).data('cycles', 1);
                window.expiredPlanData.renewal_amount = 0;
                window.expiredPlanData.cycles = 1;
                window.expiredPlanData.suggested_end_date = '';
            }

            var modalEl = document.getElementById('expiredPlanModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                var myModal = bootstrap.Modal.getOrCreateInstance(modalEl, { backdrop: 'static', keyboard: true });
                myModal.show();
            }
        }
    </script>

    @if (session('error') && (str_contains(session('error'), 'expired') || str_contains(session('error'), 'plan')))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                showExpiredPlanModal({
                    error: @json(session('error')),
                    plan_name: @json(session('plan_name')),
                    end_date: @json(session('end_date')),
                    renewal_amount: @json(session('renewal_amount', 0)),
                    billing_cycle: @json(session('billing_cycle', 'Monthly')),
                    razorpay_key_id: @json(session('razorpay_key_id', '')),
                    user_email: @json(session('user_email', '')),
                    user_name: @json(session('user_name', '')),
                    user_mobile: @json(session('user_mobile', '')),
                    username: @json(session('username', '')),
                    renewal_schedule: @json(session('renewal_schedule'))
                });
            });
        </script>
    @endif
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        (function () {
            function startExpiredRenewalPayment(allowClientMode) {
                var $btn = $('#expiredModalRenewBtn');
                var amount = parseFloat($btn.data('amount') || window.expiredPlanData.renewal_amount || 0);
                var cycles = parseInt($btn.data('cycles') || window.expiredPlanData.cycles || 1, 10);
                var loginInput = ($('#username').val() || $('#email').val() || $('input[name="username"]').val() || $('input[name="email"]').val() || '').trim();
                var userEmail = (window.expiredPlanData.email || '').trim();
                var username = (window.expiredPlanData.username || loginInput || '').trim();

                if (amount <= 0) {
                    Swal.fire('Renewal Unavailable', 'Renewal amount is 0. Please contact support.', 'warning');
                    return;
                }

                var formattedTotal = '₹' + amount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                var origHtml = '<i class="fas fa-sync-alt me-2"></i> <span id="expiredModalRenewBtnText">Renew Plan Now (' + formattedTotal + ')</span>';
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Initializing Payment...');

                var csrfToken = $('meta[name="csrf-token"]').attr('content') || "{{ csrf_token() }}";

                $.ajax({
                    url: "{{ route('plan.renewal.createOrder') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: csrfToken,
                        email: userEmail || username,
                        username: username,
                        amount: amount,
                        cycles: cycles,
                        allow_client_mode: allowClientMode ? 1 : 0
                    },
                    success: function (orderRes) {
                        if (!orderRes.status || !orderRes.data) {
                            $btn.prop('disabled', false).html(origHtml);
                            Swal.fire({ icon: 'error', title: 'Order Initialization Error', text: orderRes.message || 'Unable to initialize Razorpay payment.' });
                            return;
                        }

                        var order = orderRes.data;
                        var rzpKey = order.key_id || window.expiredPlanData.razorpay_key_id;
                        if (!rzpKey) {
                            $btn.prop('disabled', false).html(origHtml);
                            Swal.fire('Configuration Error', 'Razorpay Key ID is missing. Please contact support.', 'error');
                            return;
                        }

                        var options = {
                            key: rzpKey,
                            amount: order.amount,
                            currency: order.currency || 'INR',
                            name: order.name || 'Fablead Developers Technolab',
                            description: order.description || ('Subscription Renewal (' + cycles + ' Month' + (cycles > 1 ? 's' : '') + ')'),
                            image: "{{ image_path('admin/assets/img/companylogo.webp') }}",
                            prefill: {
                                name: (order.prefill && order.prefill.name) ? order.prefill.name : (window.expiredPlanData.user_name || ''),
                                email: (order.prefill && order.prefill.email) ? order.prefill.email : userEmail,
                                contact: (order.prefill && order.prefill.contact) ? order.prefill.contact : (window.expiredPlanData.user_mobile || '9824734531')
                            },
                            theme: { color: '#f97316' },
                            handler: function (payResponse) {
                                $btn.html('<span class="spinner-border spinner-border-sm me-2"></span> Verifying & Renewing Plan...');
                                $.ajax({
                                    url: "{{ route('plan.renewal.verifyPayment') }}",
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        _token: csrfToken,
                                        email: userEmail || username,
                                        username: username,
                                        amount: amount,
                                        unit_amount: window.expiredPlanData.unit_renewal_price || '',
                                        cycles: cycles,
                                        new_end_date: window.expiredPlanData.suggested_end_date || '',
                                        plan_name: window.expiredPlanData.plan_name,
                                        billing_cycle: window.expiredPlanData.billing_cycle,
                                        razorpay_order_id: payResponse.razorpay_order_id || (order.order_id || ''),
                                        razorpay_payment_id: payResponse.razorpay_payment_id,
                                        razorpay_signature: payResponse.razorpay_signature || ''
                                    },
                                    success: function (vRes) {
                                        if (vRes.status) {
                                            var modalEl = document.getElementById('expiredPlanModal');
                                            var modalInstance = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;
                                            if (modalInstance) { modalInstance.hide(); }
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Plan Renewed Successfully!',
                                                html: 'Your plan <strong>' + (vRes.plan_name || window.expiredPlanData.plan_name) + '</strong> has been renewed until <strong>' + (vRes.new_end_date || '') + '</strong>.',
                                                showConfirmButton: false,
                                                timer: 2200
                                            }).then(function () {
                                                if (window.expiredPlanData.password && typeof window.performAppLogin === 'function') {
                                                    window.performAppLogin();
                                                } else {
                                                    window.location.reload();
                                                }
                                            });
                                        } else {
                                            $btn.prop('disabled', false).html(origHtml);
                                            Swal.fire('Renewal Failed', vRes.message || 'Payment verification failed.', 'error');
                                        }
                                    },
                                    error: function (xhr) {
                                        $btn.prop('disabled', false).html(origHtml);
                                        var errMsg = xhr.responseJSON?.message || xhr.responseJSON?.error || 'Payment verification failed.';
                                        Swal.fire('Verification Error', errMsg, 'error');
                                    }
                                });
                            },
                            modal: {
                                ondismiss: function () {
                                    $btn.prop('disabled', false).html(origHtml);
                                }
                            }
                        };

                        if (order.order_id && !String(order.order_id).startsWith('client_ord_')) {
                            options.order_id = order.order_id;
                        }

                        try {
                            var rzp = new Razorpay(options);
                            rzp.on('payment.failed', function (failRes) {
                                $btn.prop('disabled', false).html(origHtml);
                                var err = failRes.error || {};
                                var detailsHtml = '<div style="text-align: left; font-size: 14px; line-height: 1.6; color: #334155;">' +
                                    (err.description ? '<p class="mb-1"><strong>Description:</strong> ' + err.description + '</p>' : '') +
                                    (err.code ? '<p class="mb-1"><strong>Error Code:</strong> <code>' + err.code + '</code></p>' : '') +
                                    (err.reason ? '<p class="mb-0"><strong>Reason:</strong> ' + err.reason + '</p>' : '') +
                                    '</div>';
                                Swal.fire({ icon: 'error', title: 'Payment Failed', html: detailsHtml || 'Payment was unsuccessful. Please try again.' });
                            });
                            rzp.open();
                        } catch (err) {
                            $btn.prop('disabled', false).html(origHtml);
                            Swal.fire('Checkout Error', 'Could not open Razorpay checkout: ' + err.message, 'error');
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(origHtml);
                        var msg = xhr.responseJSON?.message || xhr.responseJSON?.error || 'Failed to create payment order.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Razorpay Order Error',
                            html: '<div style="text-align: left; font-size: 14px; line-height: 1.6; color: #334155;">' +
                                '<p class="mb-2"><strong>Error:</strong> ' + msg + '</p>' +
                                '<hr style="margin: 10px 0;">' +
                                '<p class="mb-0 text-muted" style="font-size: 13px;">If you want to continue checkout directly with Key ID, click <strong>"Direct Checkout"</strong> below.</p>' +
                                '</div>',
                            showCancelButton: true,
                            confirmButtonText: 'Direct Checkout',
                            cancelButtonText: 'Close',
                            confirmButtonColor: '#f97316'
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                startExpiredRenewalPayment(true);
                            }
                        });
                    }
                });
            }

            $('#expiredModalRenewBtn').on('click', function (e) {
                e.preventDefault();
                startExpiredRenewalPayment(false);
            });
        })();
    </script>

    <!-- Legal Policy Modal -->
    <style>
        #legalPolicyModalBody > h1:first-child,
        #legalPolicyModalBody > h2:first-child,
        #legalPolicyModalBody > h3:first-child,
        #legalPolicyModalBody > h4:first-child {
            display: none;
        }
        #legalPolicyModalBody > p:first-of-type {
            color: #475569;
            font-size: 13px;
            margin-bottom: 10px;
        }
        #legalPolicyModalBody p {
            margin-bottom: 6px;
        }
        #legalPolicyModalBody ol {
            list-style: none;
            padding-left: 0;
            margin: 0 0 10px 0;
            counter-reset: modal-policy-item;
        }
        #legalPolicyModalBody ol > li {
            counter-increment: modal-policy-item;
            position: relative;
            background: #fafafa;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px 8px 40px;
            margin-bottom: 6px;
            color: #475569;
            font-size: 13px;
            line-height: 1.45;
        }
        #legalPolicyModalBody ol > li::before {
            content: counter(modal-policy-item);
            position: absolute;
            left: 10px;
            top: 8px;
            width: 22px;
            height: 22px;
            border-radius: 6px;
            background: #fff7ed;
            color: #ea580c;
            font-weight: 700;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #legalPolicyModalBody ol > li strong {
            color: #0f172a;
            display: block;
            margin-bottom: 2px;
            font-size: 13.5px;
        }
    </style>
    <div class="modal fade" id="legalPolicyModal" tabindex="-1" aria-labelledby="legalPolicyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0" style="border-radius: 16px; box-shadow: 0 20px 50px rgba(0,0,0,0.2); max-height: 75vh;">
                <div class="modal-header border-bottom" style="padding: 16px 20px;">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: #fff7ed; color: #ea580c; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="legalPolicyModalLabel" style="color: #0f172a; font-size: 16px;">Policy</h5>
                            <div style="font-size: 12px; color: #64748b;">Fablead Developers Technolab</div>
                        </div>
                    </div>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close" style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; border: none; outline: none; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 14px; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='#e2e8f0'; this.style.color='#0f172a';" onmouseout="this.style.background='#f1f5f9'; this.style.color='#64748b';">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body" id="legalPolicyModalBody" style="padding: 14px 18px; color: #334155; font-size: 13px; line-height: 1.5;">
                    <div class="text-center py-4 text-muted">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            document.querySelectorAll('.legal-policy-modal-link').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    var url = this.getAttribute('href');
                    var title = this.getAttribute('data-policy-title') || this.textContent.trim();
                    var titleEl = document.getElementById('legalPolicyModalLabel');
                    var bodyEl = document.getElementById('legalPolicyModalBody');
                    var modalEl = document.getElementById('legalPolicyModal');

                    titleEl.textContent = title;
                    bodyEl.innerHTML = '<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2" role="status"></div>Loading...</div>';

                    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();

                    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function (res) {
                            if (!res.ok) throw new Error('Failed to load');
                            return res.text();
                        })
                        .then(function (html) {
                            var doc = new DOMParser().parseFromString(html, 'text/html');
                            var card = doc.querySelector('.policy-card');
                            bodyEl.innerHTML = card ? card.innerHTML : '<p class="text-muted mb-0">No content available yet.</p>';
                        })
                        .catch(function () {
                            bodyEl.innerHTML = '<p class="text-danger mb-0">Unable to load policy content. Please try again.</p>';
                        });
                });
            });
        })();
    </script>
</body>

</html>
