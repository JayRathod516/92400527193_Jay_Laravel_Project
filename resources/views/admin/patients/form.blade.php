@extends('layouts.app')
@section('title','Patient')
@section('heading', $item ? 'Edit Patient' : 'Add Patient')
@section('content')
<form method="POST" action="{{ $item ? route('admin.patients.update',$item) : route('admin.patients.store') }}" class="card card-body" style="max-width:600px">
  @csrf @if($item) @method('PUT') @endif
  @foreach([['patient_reference','Patient Reference *','text'],['patient_name','Patient Name *','text'],['contact_number','Contact Number','text'],['email','Email','email']] as [$n,$l,$t])
  <div class="mb-3"><label class="form-label">{{ $l }}</label><input type="{{ $t }}" name="{{ $n }}" class="form-control" value="{{ old($n,$item->$n ?? '') }}"></div>
  @endforeach
  <div><button class="btn btn-primary">Save</button> <a href="{{ route('admin.patients.index') }}" class="btn btn-light">Cancel</a></div>
</form>
@endsection
