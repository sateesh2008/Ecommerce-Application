<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Dashboard · Ecommerce Admin</title>
        @vite('resources/css/app.css')
    </head>
    <body class="admin-dashboard-page">
        <div class="admin-layout">
            @include('admin.partials.sidebar')

            <main class="admin-main">
                <header class="admin-topbar">
                    <div class="breadcrumb">
                        <span>Workspace</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
                        {{-- <strong>Dashboard</strong> --}}
                    </div>

                    <div class="topbar-profile">
                        <span class="topbar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span>
                            <strong>{{ $user->name }}</strong>
                            <small>Administrator</small>
                        </span>
                    </div>
                </header>

                <div class="dashboard-content">
                    <div class="dashboard-heading">
                        <p class="section-eyebrow">YOUR WORKSPACE</p>
                        <h1>Welcome back, {{ $user->name }}<span>.</span></h1>
                        <p>Your admin workspace is ready when you are.</p>
                    </div>

                    <section class="dashboard-welcome" aria-label="Workspace welcome">
                        <div class="welcome-copy">
                            <span class="welcome-kicker"><span></span> A GOOD PLACE TO BEGIN</span>
                            <h2>Make room for<br><em>what matters.</em></h2>
                            <p>This is your quiet corner to manage the store. More of your workspace will take shape here as your admin tools grow.</p>
                        </div>
                        <div class="welcome-art" aria-hidden="true">
                            <span class="welcome-art-sun"></span>
                            <span class="welcome-art-ring"></span>
                            <span class="welcome-art-leaf"></span>
                        </div>
                        <span class="welcome-decoration" aria-hidden="true">E</span>
                    </section>

                    <footer class="dashboard-footer">
                        <span>ECOMMERCE ADMIN STUDIO</span>
                        <span>Made for the details that matter.</span>
                    </footer>
                </div>
            </main>
        </div>
    </body>
</html>
