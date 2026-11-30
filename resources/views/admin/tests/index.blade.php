@extends('layouts.app')
@section('title','Laboratory Tests')
@section('heading','Laboratory Tests')
@section('content')
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by test name or code"></div>
  <div class="col-md-3"><select name="department_id" class="form-select"><option value="">All departments</option>
    @foreach($departments as $d)<option value="{{ $d->department_id }}" @selected(request('department_id')==$d->department_id)>{{ $d->department_name }}</option>@endforeach</select></div>
  <div class="col-md-2"><select name="availability" class="form-select"><option value="">All</option>
    @foreach(['Available','Unavailable'] as $a)<option @selected(request('availability')==$a)>{{ $a }}</option>@endforeach</select></div>
  <div class="col-md-3"><button class="btn btn-primary">Filter</button> <a href="{{ route('admin.tests.index') }}" class="btn btn-light">Reset</a>
    <a href="{{ route('admin.tests.create') }}" class="btn btn-success float-end">+ Add Test</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Test name</th><th>Code</th><th>Department</th><th>Price</th><th>Availability</th><th>Action</th></tr></thead>
  @forelse($items as $i)
  <tr><td>{{ $i->test_name }}</td><td>{{ $i->test_code }}</td><td>{{ $i->department->department_name }}</td><td>₹{{ number_format($i->price,2) }}</td>
    <td><span class="badge bg-{{ $i->availability=='Available'?'success':'secondary' }}">{{ $i->availability }}</span></td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.tests.show',$i) }}">View</a>
      <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.tests.edit',$i) }}">Edit</a>
      <form class="d-inline" method="POST" action="{{ route('admin.tests.destroy',$i) }}" onsubmit="return confirm('Delete this test?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  @empty <tr><td colspan="6" class="text-center text-muted">No tests found.</td></tr>
  @endforelse
</table>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
