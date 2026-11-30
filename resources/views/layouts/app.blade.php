<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'LABCARE')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
 body{background:#f3f6fb}
 .side{background:#162b4a;min-height:100vh;width:230px;flex-shrink:0}
 .side a.nav-i{color:#cfd9e8;display:block;padding:.55rem 1rem;border-radius:6px;text-decoration:none;margin-bottom:2px}
 .side a.nav-i.active,.side a.nav-i:hover{background:#264a7a;color:#fff}
 .stat{border:0;border-radius:10px}
</style>
</head>
<body>
@php
  $isAdmin = auth()->user()->isAdmin();
  $menu = $isAdmin ? [
    ['Overview','admin.dashboard','admin.dashboard'],
    ['Laboratory Tests','admin.tests.index','admin.tests.*'],
    ['Departments','admin.departments.index','admin.departments.*'],
    ['Bookings','admin.bookings.index','admin.bookings.*'],
    ['Patients','admin.patients.index','admin.patients.*'],
  ] : [
    ['Overview','user.dashboard','user.dashboard'],
    ['Available Tests','user.tests','user.tests'],
    ['My Bookings','user.bookings.index','user.bookings.index'],
    ['New Booking','user.bookings.create','user.bookings.create'],
  ];
@endphp
<div class="d-flex">
  <aside class="side p-3">
    <h5 class="text-white mb-1">LABCARE</h5>
    <div class="small text-info mb-3">{{ $isAdmin ? 'Admin Panel' : 'User Panel' }}</div>
    @foreach($menu as [$label,$route,$pattern])
      <a class="nav-i {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
    @endforeach
    <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf
      <button class="btn btn-outline-light btn-sm w-100">Logout</button>
    </form>
  </aside>
  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between border-bottom pb-2 mb-3">
      <h4 class="mb-0">@yield('heading')</h4>
      <span class="text-muted small">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }}) | {{ now()->format('d M Y') }}</span>
    </div>
    @if(session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger py-2">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger py-2"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    @yield('content')
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
