@extends('layouts.app')
@section('title','Departments')
@section('heading','Departments')
@section('content')
<a href="{{ route('admin.departments.create') }}" class="btn btn-primary btn-sm mb-3">+ Add Department</a>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>#</th><th>Name</th><th>Description</th><th>Tests</th><th>Action</th></tr></thead>
  @forelse($items as $i)
  <tr><td>{{ $i->department_id }}</td><td>{{ $i->department_name }}</td><td>{{ $i->description }}</td><td>{{ $i->tests_count }}</td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.departments.edit',$i) }}">Edit</a>
      <form class="d-inline" method="POST" action="{{ route('admin.departments.destroy',$i) }}" onsubmit="return confirm('Delete this department?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  @empty <tr><td colspan="5" class="text-center text-muted">No departments.</td></tr>
  @endforelse
</table>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
