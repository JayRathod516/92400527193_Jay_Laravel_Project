@extends('layouts.app')
@section('title','Patients')
@section('heading','Patients')
@section('content')
<form method="GET" class="row g-2 mb-3">
  <div class="col-md-5"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name or reference"></div>
  <div class="col-md-7"><button class="btn btn-primary">Search</button> <a href="{{ route('admin.patients.index') }}" class="btn btn-light">Reset</a>
    <a href="{{ route('admin.patients.create') }}" class="btn btn-success float-end">+ Add Patient</a></div>
</form>
<table class="table table-sm bg-white align-middle">
  <thead class="table-light"><tr><th>Reference</th><th>Name</th><th>Contact</th><th>Email</th><th>Action</th></tr></thead>
  @forelse($items as $i)
  <tr><td>{{ $i->patient_reference }}</td><td>{{ $i->patient_name }}</td><td>{{ $i->contact_number }}</td><td>{{ $i->email }}</td>
    <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.patients.edit',$i) }}">Edit</a>
      <form class="d-inline" method="POST" action="{{ route('admin.patients.destroy',$i) }}" onsubmit="return confirm('Delete this patient and their bookings?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
  @empty <tr><td colspan="5" class="text-center text-muted">No patients.</td></tr>
  @endforelse
</table>
{{ $items->links('pagination::bootstrap-5') }}
@endsection
