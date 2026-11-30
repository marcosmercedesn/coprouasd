@props(['title' => 'ORCODOM'])

<!doctype html>
<html lang="es" data-theme="{{ auth()->user()->theme ?? 'system' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'ORCODOM' }} · ORCODOM</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
    <script src="{{ asset('app.js') }}" defer></script>
    @livewireStyles
</head>
<body>
    <div class="app-shell" x-data="{ navOpen: false }">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="ORCODOM, ir al inicio">
                <span class="brand-mark">O</span>
                <span><strong>ORCODOM</strong><small>Gestión cooperativa</small></span>
            </a>
            <nav class="nav" aria-label="Navegación principal">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard"></i><span>Resumen</span></a>
                @if(auth()->user()->isPlatformAdmin())
                    <a class="{{ request()->routeIs('cooperatives') ? 'active' : '' }}" href="{{ route('cooperatives') }}"><i data-lucide="building-2"></i><span>Cooperativas</span></a>
                    <a class="{{ request()->routeIs('members', 'members.*') ? 'active' : '' }}" href="{{ route('members') }}"><i data-lucide="users"></i><span>Socios</span></a>
                @else
                    <a class="{{ request()->routeIs('members', 'members.*') ? 'active' : '' }}" href="{{ route('members') }}"><i data-lucide="users"></i><span>Socios</span></a>
                    @if(auth()->user()->hasAnyRole('cooperative_admin','cashier','auditor','member'))
                        <a class="{{ request()->routeIs('savings', 'savings.*') ? 'active' : '' }}" href="{{ route('savings') }}"><i data-lucide="landmark"></i><span>Ahorros</span></a>
                    @endif
                    @if(auth()->user()->hasAnyRole('cooperative_admin','loan_officer','cashier','auditor','member'))
                        <a class="{{ request()->routeIs('loans', 'loans.*') ? 'active' : '' }}" href="{{ route('loans') }}"><i data-lucide="hand-coins"></i><span>Préstamos</span></a>
                    @endif
                    @if(auth()->user()->hasAnyRole('cooperative_admin','cashier'))
                        <a class="{{ request()->routeIs('collections.*') ? 'active' : '' }}" href="{{ route('collections.index') }}"><i data-lucide="wallet"></i><span>Cobros</span></a>
                    @endif
                    @if(auth()->user()->hasAnyRole('cooperative_admin','loan_officer','auditor','member'))
                        <a class="{{ request()->routeIs('scores') ? 'active' : '' }}" href="{{ route('scores') }}"><i data-lucide="gauge"></i><span>Score</span></a>
                    @endif
                    @if(auth()->user()->hasAnyRole('cooperative_admin','auditor'))
                        <a class="{{ request()->routeIs('reports*') ? 'active' : '' }}" href="{{ route('reports') }}"><i data-lucide="chart-no-axes-combined"></i><span>Reportes</span></a>
                        <a class="{{ request()->routeIs('audit') ? 'active' : '' }}" href="{{ route('audit') }}"><i data-lucide="shield-check"></i><span>Auditoría</span></a>
                    @endif
                    @if(auth()->user()->hasAnyRole('cooperative_admin','loan_officer','auditor','member'))
                        <a class="{{ request()->routeIs('documents*') ? 'active' : '' }}" href="{{ route('documents') }}"><i data-lucide="folder-lock"></i><span>Documentos</span></a>
                    @endif
                    @if(auth()->user()->role === 'cooperative_admin')
                        <a class="{{ request()->routeIs('loan-products') ? 'active' : '' }}" href="{{ route('loan-products') }}"><i data-lucide="sliders-horizontal"></i><span>Productos de préstamo</span></a>
                        <a class="{{ request()->routeIs('users') ? 'active' : '' }}" href="{{ route('users') }}"><i data-lucide="user-cog"></i><span>Usuarios</span></a>
                    @endif
                @endif
            </nav>
            <div class="sidebar-footer">
                <div class="tenant-dot"></div>
                <div><small>Contexto activo</small><strong>{{ auth()->user()->cooperative?->name ?? 'Plataforma ORCODOM' }}</strong></div>
            </div>
        </aside>
        <div class="workspace">
            <header class="topbar">
                <button class="icon-button mobile-menu" type="button" aria-label="Abrir menú" data-nav-toggle><i data-lucide="menu"></i></button>
                <div class="page-heading"><span>{{ now()->translatedFormat('l, j \d\e F') }}</span><h1>{{ $title ?? 'ORCODOM' }}</h1></div>
                <div class="top-actions">
                    <button class="icon-button" type="button" data-theme-toggle title="Cambiar tema" aria-label="Cambiar tema"><i data-lucide="sun-moon"></i></button>
                    <div class="user-menu"><span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ str_replace('_', ' ', auth()->user()->role) }}</small></div></div>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-button" type="submit" title="Cerrar sesión" aria-label="Cerrar sesión"><i data-lucide="log-out"></i></button></form>
                </div>
            </header>
            <main class="content">
                @if(session('success'))<div class="notice success"><i data-lucide="circle-check"></i>{{ session('success') }}</div>@endif
                {{ $slot }}
            </main>
        </div>
    </div>
    <div class="nav-scrim" data-nav-scrim></div>
    @livewireScripts
</body>
</html>