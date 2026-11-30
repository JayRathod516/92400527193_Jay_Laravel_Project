@extends('layouts.app')
@section('title','Bookings')
@section('heading','Test Bookings')
@section('content')
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Patient reference or test"></div>
  <div class="col-md-2"><select name="status" class="form-select"><option value="">All statuses</option>
    @foreach(['Pending','Confirmed','Cancelled'] as $s)<option @selected(request('status')==$s)>{{ $s }}</option>@endforeach</select></div>
  <div class="col-md-2"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
  <div class="col-md-4"><button class="btn btn-primary">Filter</button> <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">Reset</a>
    <a href="{{ route('admin.bookings.create') }}" class="btn btn-success float-end">+ Create Booking</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Patient ref.</th><th>Patient</th><th>Requested test</th><th>Booking date</th><th>Status</th><th>Action</th></tr></thead>
  @forelse($items as $i)
  <tr><td>{{ $i->patient->patient_reference }}</td><td>{{ $i->patient->patient_name }}</td><td>{{ $i->test->test_name }}</td><td>{{ $i->booking_date->format('d M Y') }}</td>
    <td><span class="badge bg-{{ ['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$i->status] }}">{{ $i->status }}</span></td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.bookings.edit',$i) }}">Edit</a>
      <form class="d-inline" method="POST" action="{{ route('admin.bookings.destroy',$i) }}" onsubmit="return confirm('Delete this booking?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  @empty <tr><td colspan="6" class="text-center text-muted">No bookings found.</td></tr>
  @endforelse
</table>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
