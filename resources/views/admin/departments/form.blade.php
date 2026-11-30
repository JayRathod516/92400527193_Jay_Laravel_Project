@extends('layouts.app')
@section('title','Department')
@section('heading', $item ? 'Edit Department' : 'Add Department')
@section('content')
<form method="POST" action="{{ $item ? route('admin.departments.update',$item) : route('admin.departments.store') }}" class="card card-body" style="max-width:600px">
  @csrf @if($item) @method('PUT') @endif
  <div class="mb-3"><label class="form-label">Department Name *</label>
    <input name="department_name" class="form-control" value="{{ old('department_name',$item->department_name ?? '') }}"></div>
  <div class="mb-3"><label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description',$item->description ?? '') }}</textarea></div>
  <div><button class="btn btn-primary">Save</button> <a href="{{ route('admin.departments.index') }}" class="btn btn-light">Cancel</a></div>
</form>
@endsection
