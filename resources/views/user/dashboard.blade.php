@extends('layouts.app')
@section('title','My Dashboard')
@section('heading','Welcome, '.auth()->user()->name)
@section('content')
<p class="text-muted">Your patient reference: <strong>{{ $patient->patient_reference ?? 'N/A' }}</strong></p>
<div class="row g-3 mb-4">
  @foreach([['Available Tests',$availableTests],['My Bookings',$myTotal],['My Pending',$myPending]] as [$l,$v])
  <div class="col-md-4"><div class="card stat shadow-sm"><div class="card-body"><div class="text-muted small">{{ $l }}</div><div class="fs-2 fw-bold">{{ $v }}</div></div></div></div>
  @endforeach
</div>
<a href="{{ route('user.bookings.create') }}" class="btn btn-primary btn-sm mb-3">+ Book a Test</a>
<h6>Recent bookings</h6>
<table class="table table-sm bg-white">
  <thead class="table-light"><tr><th>Test</th><th>Date</th><th>Status</th></tr></thead>
  @forelse($recent as $b)
  <tr><td>{{ $b->test->test_name }}</td><td>{{ $b->booking_date->format('d M Y') }}</td>
      <td><span class="badge bg-{{ ['Pending'=>'warning','Confirmed'=>'success','Cancelled'=>'secondary'][$b->status] }}">{{ $b->status }}</span></td></tr>
  @empty <tr><td colspan="3" class="text-center text-muted">No bookings yet.</td></tr>
  @endforelse
</table>
@endsection
