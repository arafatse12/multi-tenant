@extends('layouts.app', ['title' => 'Owners'])
@section('content')
<a href="{{ route('admin.owners.create') }}" class="btn btn-primary mb-3">Create Owner</a>
<table class="table table-bordered">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($owners as $o)
    <tr>
      <td>{{ $o->id }}</td>
      <td>{{ $o->name }}</td>
      <td>{{ $o->email }}</td>
      <td>
        <a class="btn btn-sm btn-secondary" href="{{ route('admin.owners.edit',$o) }}">Edit</a>
        <form method="post" action="{{ route('admin.owners.destroy',$o) }}" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $owners->links() }}
@endsection
