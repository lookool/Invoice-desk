<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Overview') | Invoice Desk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">ID</span> Invoice Desk</a>
        <p class="nav-label">WORKSPACE</p>
        @foreach(['dashboard' => 'Overview', 'invoices.index' => 'Invoices', 'customers.index' => 'Customers', 'products.index' => 'Catalog'] as $route => $label)
            <a class="nav-link {{ request()->routeIs(explode('.', $route)[0].'*') ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
        @endforeach
        <small class="sidebar-footer">Local workspace · USD</small>
    </aside>
    <main>
        <header class="topbar"><span>Finance / @yield('title', 'Overview')</span><span class="pill">Workspace</span></header>
        @if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
