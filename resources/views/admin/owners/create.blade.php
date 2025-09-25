@extends('layouts.app', ['title' => 'Create Owner'])
@section('content')
<form method="post" action="{{ route('admin.owners.store') }}">
  @csrf
  <div class="mb-2"><label>Name</label><input class="form-control" name="name"></div>
  <div class="mb-2"><label>Email</label><input class="form-control" name="email" type="email"></div>
  <div class="mb-2"><label>Password</label><input class="form-control" name="password" type="password"></div>
  <div class="mb-2"><label>Building Name</label><input class="form-control" name="building_name"></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
