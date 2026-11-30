<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>LABCARE Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#162b4a">
<div class="container d-flex align-items-center justify-content-center py-4" style="min-height:100vh">
  <div class="card shadow border-0" style="width:440px"><div class="card-body p-4">
    <h4 class="text-center mb-3">User Registration</h4>
    <form method="POST" action="{{ route('register') }}">@csrf
      @foreach([['name','Full Name','text'],['username','Username','text'],['email','Email','email'],['contact_number','Contact Number','text'],['password','Password','password'],['password_confirmation','Confirm Password','password']] as [$n,$l,$t])
      <div class="mb-3"><label class="form-label">{{ $l }}</label>
        <input type="{{ $t }}" name="{{ $n }}" value="{{ $t==='password' ? '' : old($n) }}" class="form-control @error($n) is-invalid @enderror">
        @error($n)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      @endforeach
      <button class="btn btn-primary w-100">Register</button>
    </form>
    <p class="text-center small mt-3 mb-0">Already registered? <a href="{{ route('login') }}">Login</a></p>
  </div></div>
</div>
</body></html>
