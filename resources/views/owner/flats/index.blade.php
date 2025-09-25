@extends('layouts.app', ['title' => 'Flats'])
@section('content')
<a href="{{ route('owner.flats.create') }}" class="btn btn-primary mb-3">Create Flat</a>
<table class="table table-bordered">
  <thead><tr><th>#</th><th>Flat No.</th><th>Owner</th><th>Contact</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($flats as $f)
    <tr>
      <td>{{ $f->id }}</td>
      <td>{{ $f->flat_number }}</td>
      <td>{{ $f->owner_name }}</td>
      <td>{{ $f->owner_contact }}</td>
      <td>{{ $f->owner_email }}</td>
      <td>
        <a href="{{ route('owner.flats.edit',$f) }}" class="btn btn-sm btn-secondary">Edit</a>
        <form method="post" action="{{ route('owner.flats.destroy',$f) }}" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $flats->links() }}
@endsection
