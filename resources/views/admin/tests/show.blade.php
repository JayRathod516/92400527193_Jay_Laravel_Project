@extends('layouts.app')
@section('title','Test Details')
@section('heading','Test Details')
@section('content')
<div class="card card-body" style="max-width:600px">
  <dl class="row mb-0">
    <dt class="col-4">Test Name</dt><dd class="col-8">{{ $item->test_name }}</dd>
    <dt class="col-4">Code</dt><dd class="col-8">{{ $item->test_code }}</dd>
    <dt class="col-4">Department</dt><dd class="col-8">{{ $item->department->department_name }}</dd>
    <dt class="col-4">Price</dt><dd class="col-8">₹{{ number_format($item->price,2) }}</dd>
    <dt class="col-4">Availability</dt><dd class="col-8">{{ $item->availability }}</dd>
    <dt class="col-4">Preparation</dt><dd class="col-8">{{ $item->preparation_instructions ?: '-' }}</dd>
  </dl>
</div>
<a href="{{ route('admin.tests.index') }}" class="btn btn-light mt-3">Back</a>
@endsection
