<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Login | Krish Villa</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-krish.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <main class="login-container">

        <!-- =========================
             LEFT PANEL
        ========================== -->

        <section class="visual-panel">

            <!-- Logo kiri atas -->

            <div class="brand">

                <img src="{{ asset('images/logo-krish.png') }}"
                     alt="Krish Villa Logo"
                     class="brand-logo">

                <div class="brand-text">
                    <div class="brand-name">KRISH</div>
                    <div class="brand-location">UBUD</div>
                </div>

            </div>

            <!-- Tulisan kiri bawah -->

            <div class="visual-content">

                <h1>
                    A peaceful retreat<br>
                    <span>surrounded by nature.</span>
                </h1>

                <p class="visual-location">
                    UBUD, BALI, INDONESIA
                </p>

            </div>

        </section>


        <!-- =========================
             RIGHT PANEL
        ========================== -->

        <section class="login-panel">

            <div class="login-content">

                <!-- Logo resmi villa -->

                <div class="villa-logo">

                    <img src="{{ asset('images/logo-krish.png') }}"
                         alt="Krish Villa Logo">

                    <div class="logo-name">KRISH</div>
                    <div class="logo-location">VILLA UBUD</div>
                    <div class="logo-divider"></div>

                </div>

                <!-- Login heading -->

                <div class="login-heading">

                    <p class="portal-label">
                        ADMINISTRATOR PORTAL
                    </p>

                    <h2>Welcome back.</h2>

                    <p class="subtitle">
                        Sign in to manage your property.
                    </p>

                </div>

                <!-- Error message -->

                @if ($errors->any())
                    <div class="error-message" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Login form -->

                <form action="{{ route('admin.login.submit') }}"
                      method="POST">

                    @csrf

                    <!-- Email -->

                    <div class="form-group">

                        <label for="email">Email address</label>

                        <div class="input-wrapper">

                            <svg class="input-icon"
                                 width="20"
                                 height="20"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <rect x="3" y="5"
                                      width="18" height="14"
                                      rx="2"/>

                                <path d="m3 7 9 6 9-6"/>

                            </svg>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   placeholder="Enter your email"
                                   value="{{ old('email') }}"
                                   autocomplete="username"
                                   required>

                        </div>

                    </div>

                    <!-- Password -->

                    <div class="form-group">

                        <label for="password">Password</label>

                        <div class="input-wrapper">

                            <svg class="input-icon"
                                 width="20"
                                 height="20"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <rect x="4" y="11"
                                      width="16" height="10"
                                      rx="2"/>

                                <path d="M8 11V7a4 4 0 0 1 8 0v4"/>

                            </svg>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   required>

                            <button type="button"
                                    class="toggle-password"
                                    id="togglePassword"
                                    aria-label="Show password"
                                    aria-pressed="false">

                                <svg width="20"
                                     height="20"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.5"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M2 12s3.6-7 10-7
                                             10 7 10 7
                                             -3.6 7-10 7
                                             -10-7-10-7Z"/>

                                    <circle cx="12"
                                            cy="12"
                                            r="3"/>

                                    <path id="eyeSlash"
                                          d="M3 3L21 21"
                                          style="display:none"/>

                                </svg>

                            </button>

                        </div>

                    </div>

                    <!-- Sign in button -->

                    <button type="submit" class="login-button">

                        <span>SIGN IN</span>
                        <span class="button-arrow">→</span>

                    </button>

                </form>

                <!-- Back to website -->

                <a href="{{ route('home') }}" class="back-link">
                    ← Back to website
                </a>

                <!-- Footer -->

                <footer class="login-footer">

                    &copy; {{ date('Y') }} Krish Villa Ubud.
                    All rights reserved.

                </footer>

            </div>

        </section>

    </main>


    <!-- Show and hide password -->

    <script>

        const password = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeSlash = document.getElementById('eyeSlash');

        togglePassword.addEventListener('click', function () {

            const isHidden = password.type === 'password';

            password.type = isHidden ? 'text' : 'password';

            eyeSlash.style.display = isHidden ? 'block' : 'none';

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );

            togglePassword.setAttribute(
                'aria-pressed',
                String(isHidden)
            );

        });

    </script>

</body>
</html>
