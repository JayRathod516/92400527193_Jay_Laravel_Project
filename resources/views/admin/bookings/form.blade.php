@extends('layouts.app')
@section('title','Booking')
@section('heading', $item ? 'Edit Booking' : 'Create Booking')
@section('content')
<form method="POST" action="{{ $item ? route('admin.bookings.update',$item) : route('admin.bookings.store') }}" class="card card-body" style="max-width:700px">
  @csrf @if($item) @method('PUT') @endif
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Patient Reference *</label><select name="patient_id" class="form-select"><option value="">Select patient</option>
      @foreach($patients as $p)<option value="{{ $p->patient_id }}" @selected(old('patient_id',$item->patient_id ?? '')==$p->patient_id)>{{ $p->patient_reference }} - {{ $p->patient_name }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Requested Test *</label><select name="test_id" class="form-select"><option value="">Select laboratory test</option>
      @foreach($tests as $t)<option value="{{ $t->test_id }}" @selected(old('test_id',$item->test_id ?? '')==$t->test_id)>{{ $t->test_name }} ({{ $t->test_code }})</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Booking Date *</label>
      <input type="date" name="booking_date" class="form-control" @unless($item) min="{{ now()->toDateString() }}" @endunless value="{{ old('booking_date',optional($item->booking_date ?? null)->toDateString()) }}"></div>
    <div class="col-md-6"><label class="form-label">Booking Status *</label><select name="status" class="form-select">
      @foreach(['Pending','Confirmed','Cancelled'] as $s)<option @selected(old('status',$item->status ?? 'Pending')==$s)>{{ $s }}</option>@endforeach</select></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Save Booking</button> <a href="{{ route('admin.bookings.index') }}" class="btn btn-light">Cancel</a></div>
</form>
@endsection
