@extends('layouts.app')
@section('title','Admin Dashboard')
@section('heading','Overview')
@section('content')
<div class="row g-3 mb-4">
  @foreach([['Total Tests',$totalTests],['Available Tests',$availableTests],['Total Bookings',$totalBookings],['Pending',$pending]] as [$l,$v])
  <div class="col-md-3"><div class="card stat shadow-sm"><div class="card-body"><div class="text-muted small">{{ $l }}</div><div class="fs-2 fw-bold">{{ $v }}</div></div></div></div>
  @endforeach
</div>
<h6>Recent bookings</h6>
<table class="table table-sm bg-white">
  <thead class="table-light"><tr><th>Patient ref.</th><th>Test</th><th>Date</th><th>Status</th></tr></thead>
  @forelse($recent as $b)
  <tr><td>{{ $b->patient->patient_reference }}</td><td>{{ $b->test->test_name }}</td><td>{{ $b->booking_date->format('d M Y') }}</td>
      <td><span class="badge bg-{{ ['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$b->status] }}">{{ $b->status }}</span></td></tr>
  @empty <tr><td colspan="4" class="text-center text-muted">No bookings yet.</td></tr>
  @endforelse
</table>
@endsection
