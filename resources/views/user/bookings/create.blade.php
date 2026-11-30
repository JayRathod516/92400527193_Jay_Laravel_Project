@extends('layouts.app')
@section('title','New Booking')
@section('heading','Create Booking')
@section('content')
<form method="POST" action="{{ route('user.bookings.store') }}" class="card card-body" style="max-width:600px">@csrf
  <div class="mb-3"><label class="form-label">Patient Reference</label><input class="form-control" value="{{ $patient->patient_reference }}" disabled></div>
  <div class="mb-3"><label class="form-label">Requested Test *</label><select name="test_id" class="form-select"><option value="">Select laboratory test</option>
    @foreach($tests as $t)<option value="{{ $t->test_id }}" @selected(old('test_id',$selected)==$t->test_id)>{{ $t->test_name }} - ₹{{ number_format($t->price,2) }}</option>@endforeach</select></div>
  <div class="mb-3"><label class="form-label">Booking Date *</label><input type="date" name="booking_date" min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Status</label><input class="form-control" value="Pending" disabled></div>
  <div><button class="btn btn-primary">Save Booking</button> <a href="{{ route('user.dashboard') }}" class="btn btn-light">Cancel</a></div>
</form>
@endsection
