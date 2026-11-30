@extends('layouts.app')
@section('title','My Bookings')
@section('heading','My Bookings')
@section('content')
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>
    @foreach(['Pending','Confirmed','Cancelled'] as $s)<option @selected(request('status')==$s)>{{ $s }}</option>@endforeach</select></div>
  <div class="col-md-9"><button class="btn btn-primary">Filter</button> <a href="{{ route('user.bookings.index') }}" class="btn btn-light">Reset</a>
    <a href="{{ route('user.bookings.create') }}" class="btn btn-success float-end">+ New Booking</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Test</th><th>Department</th><th>Booking date</th><th>Status</th><th>Action</th></tr></thead>
  @forelse($items as $i)
  <tr><td>{{ $i->test->test_name }}</td><td>{{ $i->test->department->department_name }}</td><td>{{ $i->booking_date->format('d M Y') }}</td>
    <td><span class="badge bg-{{ ['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$i->status] }}">{{ $i->status }}</span></td>
    <td>@if($i->status==='Pending')
      <form method="POST" action="{{ route('user.bookings.cancel',$i) }}" onsubmit="return confirm('Cancel this booking?')">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger">Cancel</button></form>@endif</td></tr>
  @empty <tr><td colspan="5" class="text-center text-muted">No bookings found.</td></tr>
  @endforelse
</table>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
