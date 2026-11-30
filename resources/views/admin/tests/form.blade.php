@extends('layouts.app')
@section('title','Test')
@section('heading', $item ? 'Edit Test' : 'Add Test')
@section('content')
<form method="POST" action="{{ $item ? route('admin.tests.update',$item) : route('admin.tests.store') }}" class="card card-body" style="max-width:700px">
  @csrf @if($item) @method('PUT') @endif
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Test Name *</label><input name="test_name" class="form-control" value="{{ old('test_name',$item->test_name ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Test Code *</label><input name="test_code" class="form-control" value="{{ old('test_code',$item->test_code ?? '') }}"></div>
    <div class="col-md-5"><label class="form-label">Department *</label><select name="department_id" class="form-select"><option value="">Select</option>
      @foreach($departments as $d)<option value="{{ $d->department_id }}" @selected(old('department_id',$item->department_id ?? '')==$d->department_id)>{{ $d->department_name }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Price (₹) *</label><input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price',$item->price ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Availability *</label><select name="availability" class="form-select">
      @foreach(['Available','Unavailable'] as $a)<option @selected(old('availability',$item->availability ?? 'Available')==$a)>{{ $a }}</option>@endforeach</select></div>
    <div class="col-12"><label class="form-label">Preparation Instructions</label><textarea name="preparation_instructions" rows="3" class="form-control">{{ old('preparation_instructions',$item->preparation_instructions ?? '') }}</textarea></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Save</button> <a href="{{ route('admin.tests.index') }}" class="btn btn-light">Cancel</a></div>
</form>
@endsection
