<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>LABCARE Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#162b4a">
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="card shadow border-0" style="width:400px"><div class="card-body p-4">
    <h4 class="text-center mb-1">LABCARE</h4>
    <p class="text-center text-muted small">Laboratory Test Management System</p>
    <form method="POST" action="{{ route('login') }}">@csrf
      <div class="mb-3"><label class="form-label">Username or Email</label>
        <input name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" autofocus>
        @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="mb-3"><label class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="rem"><label class="form-check-label" for="rem">Remember me</label></div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center small mt-3 mb-0">New patient? <a href="{{ route('register') }}">Create account</a></p>
  </div></div>
</div>
</body></html>
