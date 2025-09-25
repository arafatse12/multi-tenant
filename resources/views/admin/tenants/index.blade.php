@extends('layouts.app', ['title' => 'Tenants'])
@section('content')
<a href="{{ route('admin.tenants.create') }}" class="btn btn-primary mb-3">Create Tenant</a>
<table class="table table-bordered">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Building</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($tenants as $t)
    <tr>
      <td>{{ $t->id }}</td>
      <td>{{ $t->name }}</td>
      <td>{{ $t->email }}</td>
      <td>{{ $t->building->name ?? '-' }}</td>
      <td>
        <form method="post" action="{{ route('admin.tenants.destroy',$t) }}" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $tenants->links() }}
@endsection
