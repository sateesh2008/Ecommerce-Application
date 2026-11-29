<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Admin Login · Ecommerce Admin</title>
        @vite('resources/css/app.css')
    </head>
    <body class="admin-auth-page">
        <main class="auth-shell">
            <section class="auth-story" aria-label="Ecommerce Admin">
                <div class="auth-brand">
                    <span class="brand-mark" aria-hidden="true">E</span>
                    <span class="brand-name">
                        <strong>ecommerce</strong>
                        <small>ADMIN STUDIO</small>
                    </span>
                </div>

                <div class="story-copy">
                    <p class="story-eyebrow"><span></span> A quieter kind of control</p>
                    <h2>Thoughtful commerce,<br><em>beautifully managed.</em></h2>
                    <p class="story-description">A considered space for the people behind the store. Sign in to continue to your workspace.</p>
                </div>

                <div class="story-art" aria-hidden="true">
                    <span class="art-orbit art-orbit-one"></span>
                    <span class="art-orbit art-orbit-two"></span>
                    <span class="art-sun"></span>
                    <span class="art-leaf art-leaf-one"></span>
                    <span class="art-leaf art-leaf-two"></span>
                </div>

                <p class="story-note">Made for the details that matter.</p>
            </section>

            <section class="auth-panel">
                <div class="auth-panel-meta">
                    <span>ADMIN PORTAL</span>
                    <span class="secure-label"><span></span> Secure sign in</span>
                </div>

                <div class="auth-card">
                    <div class="auth-heading">
                        <p class="section-eyebrow">WELCOME BACK</p>
                        <h1>Sign in to your<br>workspace.</h1>
                        <p>Enter your administrator details to continue.</p>
                    </div>

                    @if ($errors->any())
                        <div class="auth-errors" role="alert" aria-live="polite">
                            <span class="error-mark" aria-hidden="true">!</span>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form class="auth-form" method="POST" action="{{ route('admin.login.store') }}">
                        @csrf
                        <div class="form-field">
                            <label for="email">Email address</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="3.5" y="5" width="17" height="14" rx="2.5"></rect>
                                    <path d="m4.5 7 7.5 6 7.5-6"></path>
                                </svg>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@yourstore.com" autocomplete="username" required autofocus>
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="password">Password</label>
                            <div class="input-wrap">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="4.5" y="10" width="15" height="11" rx="2"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    <path d="M12 14v3"></path>
                                </svg>
                                <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="remember-option" for="remember">
                                <input id="remember" name="remember" type="checkbox" value="1">
                                <span class="custom-checkbox" aria-hidden="true"></span>
                                <span>Remember me</span>
                            </label>
                            <span class="access-note">Administrators only</span>
                        </div>

                        <button class="login-button" type="submit">
                            <span>Sign in</span>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </button>
                    </form>

                    <p class="auth-footnote"><span class="auth-footnote-mark" aria-hidden="true"></span> Your store, thoughtfully in hand.</p>
                </div>

                <div class="auth-panel-footer">
                    <span>Copyright {{ date('Y') }} Ecommerce Admin</span>
                    <span>Private workspace</span>
                </div>
            </section>
        </main>
    </body>
</html>
