<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Atapos-Login</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/icons/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/icons/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/icons/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="MyWebSite" />
    <link rel="manifest" href="{{ asset('assets/icons/.webmanifest') }}" />
    <!-- CSS files -->
    <link rel="stylesheet" href="{{ asset('assets/css/tabler.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .login-container {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Formulaire de login - Visible sur tous les écrans */
        .login-form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: #ffffff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        /* Section image - Cachée sur mobile, visible sur tablette et desktop */
        .login-image-section {
            display: none;
            background-image: url({{ asset('assets/img/2.jpg') }});
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        /* Overlay pour améliorer la lisibilité du contenu sur l'image */
        .login-image-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(32, 107, 196, 0.85) 0%, rgba(32, 107, 196, 0.7) 100%);
        }

        /* Contenu centré dans la section image */
        .image-content {
            position: relative;
            z-index: 1;
            color: white;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            padding: 3rem 2rem;
        }

        /* Conteneur principal pour centrer verticalement */
        .image-main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 500px;
        }

        .image-content h1 {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
            width: 100%;
        }

        .image-content p.lead-text {
            font-size: 1.1rem;
            opacity: 0.95;
            max-width: 400px;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            text-align: center;
            width: 100%;
        }

        .features-container {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        .feature-item {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            width: 100%;
            text-align: left;
        }

        .feature-item .icon-wrapper {
            background: white;
            border-radius: 50%;
            padding: 0.75rem;
            margin-right: 1rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-item .icon-wrapper svg {
            width: 20px;
            height: 20px;
        }

        .feature-item span {
            font-size: 1rem;
            font-weight: 500;
        }

        /* Footer de la section image - CORRECTION ICI */
        .image-footer {
            width: 100%;
            text-align: center;
            padding-top: 2rem;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .copyright-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .tagline-text {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.8rem;
            margin-bottom: 0;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .logo-container img {
            max-width: 250px;
            height: auto;
            width: 100%;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Tablet (768px et plus) */
        @media (min-width: 768px) {
            .login-container {
                flex-direction: row;
                min-height: 100vh;
            }

            .login-form-section {
                width: 50%;
                padding: 2rem;
                justify-content: center;
            }

            .login-image-section {
                display: block;
                width: 50%;
            }

            .form-wrapper {
                max-width: 350px;
            }

            /* Correction spécifique pour tablette */
            .image-content {
                padding: 4rem 2rem 2rem;
                justify-content: space-between;
            }

            .image-main-content {
                justify-content: center;
                padding: 0;
            }

            .image-footer {
                width: 100%;
                max-width: 500px;
                margin-left: auto;
                margin-right: auto;
                padding: 2rem 0 0;
            }
        }

        /* Desktop (992px et plus) */
        @media (min-width: 992px) {
            .login-form-section {
                width: 40%;
            }

            .login-image-section {
                width: 60%;
            }

            .form-wrapper {
                max-width: 380px;
            }

            .image-content h1 {
                font-size: 3rem;
            }

            .image-content p.lead-text {
                font-size: 1.2rem;
                max-width: 450px;
            }

            .feature-item span {
                font-size: 1.1rem;
            }

            .image-content {
                padding: 5rem 3rem 3rem;
            }
        }

        /* Large Desktop (1200px et plus) */
        @media (min-width: 1200px) {
            .form-wrapper {
                max-width: 420px;
            }

            .login-form-section {
                padding: 3rem;
            }

            .image-content {
                padding: 6rem 4rem 4rem;
            }

            .image-main-content {
                max-width: 550px;
            }
        }

        /* Mobile adjustments */
        @media (max-width: 767.98px) {
            .login-form-section {
                padding: 1.5rem 1rem;
            }

            .logo-container {
                margin-bottom: 2rem;
            }

            .logo-container img {
                max-width: 180px;
            }
        }

        /* Très petits mobiles */
        @media (max-width: 375px) {
            .login-form-section {
                padding: 1rem 0.75rem;
            }

            .logo-container img {
                max-width: 160px;
            }
        }

        /* Animation subtile */
        .login-form-section {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Amélioration du formulaire */
        .form-control {
            padding: 0.75rem 1rem;
            border: 1px solid #e1e5eb;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #206bc4;
            box-shadow: 0 0 0 3px rgba(32, 107, 196, 0.1);
        }

        .btn-primary {
            background-color: #206bc4;
            border-color: #206bc4;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #1a5aa3;
            border-color: #1a5aa3;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(32, 107, 196, 0.15);
        }

        .copyright-link {
            color: inherit;
            /* garde la couleur du texte */
            text-decoration: none;
            /* enlève le soulignement */
            font-weight: 500;
        }

        .copyright-link:hover {
            text-decoration: underline;
            /* soulignement au survol */
        }
    </style>
</head>

<body class="bg-white">
    <div class="login-page">
        <div class="login-container">
            <!-- Section du formulaire - Toujours visible -->
            <section class="login-form-section">
                <div class="form-wrapper">
                    <div class="logo-container">
                        {{-- <img src="{{ asset('assets/img/ataposLogo.png') }}" alt="AtaPOS Logo" class="logo"> --}}
                        <img src="{{ asset('assets/icons/ata.png') }}" alt="AtaPOS Logo" class="logo">
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" autocomplete="off" novalidate>
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email"
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" required autocomplete="email" autofocus
                                placeholder="Enter your email address">
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">{{ __('Password') }}</label>
                            <div class="input-group input-group-flat">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    required autocomplete="current-password" placeholder="Enter your password">
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        <strong>{{ $message }}</strong>
                                    </div>
                                @enderror
                            </div>
                            <div class="d-flex justify-content-end mt-2">
                                <a href="./forgot-password.html" class="form-label-description text-primary">
                                    {{ __('Forgot Password?') }}
                                </a>
                            </div>
                        </div>

                        <div class="form-footer">
                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                {{ __('Sign In') }}
                            </button>
                        </div>
                    </form>

                    <!-- Footer optionnel pour mobile -->
                    <div class="text-center mt-5 d-md-none">
                        <p class="text-muted">© {{ date('Y') }} AtaPOS. All rights reserved.</p>
                    </div>
                </div>
            </section>

            <!-- Section de l'image (visible uniquement sur tablette et desktop) -->
            <section class="login-image-section">
                <div class="image-content">
                    <div class="image-main-content">
                        <h1>Welcome Back</h1>
                        <p class="lead-text">
                            Sign in to access your AtaPOS dashboard and<br>
                            manage your business efficiently.
                        </p>

                        <div class="features-container">
                            <div class="feature-item">
                                <div class="icon-wrapper">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="#206bc4" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                    </svg>
                                </div>
                                <span>Secure & Reliable</span>
                            </div>

                            <div class="feature-item">
                                <div class="icon-wrapper">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="#206bc4" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="7" width="20" height="14" rx="2"
                                            ry="2"></rect>
                                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                    </svg>
                                </div>
                                <span>Mobile Friendly</span>
                            </div>

                            <div class="feature-item">
                                <div class="icon-wrapper">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="#206bc4" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                </div>
                                <span>24/7 Support</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer centré sur tous les écrans -->
                    <div class="image-footer">
                        <p class="copyright-text mb-1">
                            © {{ date('Y') }}
                            <a href="https://atalou.com/" target="_blank" rel="noopener noreferrer"
                                class="copyright-link">
                                atalou.com
                            </a>
                        </p>

                        <p class="tagline-text">Professional Point of Sale Solution</p>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Libs JS -->
    <!-- Tabler Core -->
    <script src="{{ asset('assets/js/tabler.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
        // Toastr configuration
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000",
            "extendedTimeOut": "1000"
        };

        // Afficher les messages Toastr
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        @if (session('warning'))
            toastr.warning('{{ session('warning') }}');
        @endif

        // Focus sur le champ email au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const emailField = document.getElementById('email');
            if (emailField) {
                emailField.focus();
            }
        });
    </script>
</body>

</html>
