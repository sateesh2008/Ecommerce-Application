<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Products') · Ecommerce Admin</title>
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
                        <strong>@yield('page-title', 'Products')</strong>
                    </div>

                    <div class="topbar-profile">
                        <span class="topbar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>Administrator</small>
                        </span>
                    </div>
                </header>

                <div class="dashboard-content product-content">
                    @if (session('status'))
                        <div class="product-alert is-success" role="status">{{ session('status') }}</div>
                    @endif

                    @yield('content')

                    <footer class="dashboard-footer">
                        <span>ECOMMERCE ADMIN STUDIO</span>
                        <span>Made for the details that matter.</span>
                    </footer>
                </div>
            </main>
        </div>
    </body>
</html>
