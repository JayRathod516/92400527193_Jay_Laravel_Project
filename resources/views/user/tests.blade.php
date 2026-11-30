@extends('layouts.app')
@section('title','Available Tests')
@section('heading','Available Tests')
@section('content')
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-5"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by test name or code"></div>
  <div class="col-md-3"><select name="department_id" class="form-select"><option value="">All departments</option>
    @foreach($departments as $d)<option value="{{ $d->department_id }}" @selected(request('department_id')==$d->department_id)>{{ $d->department_name }}</option>@endforeach</select></div>
  <div class="col-md-4"><button class="btn btn-primary">Filter</button> <a href="{{ route('user.tests') }}" class="btn btn-light">Reset</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Test</th><th>Code</th><th>Department</th><th>Price</th><th>Preparation</th><th></th></tr></thead>
  @forelse($items as $i)
  <tr><td>{{ $i->test_name }}</td><td>{{ $i->test_code }}</td><td>{{ $i->department->department_name }}</td><td>₹{{ number_format($i->price,2) }}</td>
    <td class="small">{{ $i->preparation_instructions ?: '-' }}</td>
    <td><a class="btn btn-sm btn-primary" href="{{ route('user.bookings.create',['test_id'=>$i->test_id]) }}">Book</a></td></tr>
  @empty <tr><td colspan="6" class="text-center text-muted">No tests found.</td></tr>
  @endforelse
</table>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
