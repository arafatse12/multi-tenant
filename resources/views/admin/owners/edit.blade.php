@extends('layouts.app', ['title' => 'Edit Owner'])
@section('content')
<form method="post" action="{{ route('admin.owners.update', $owner) }}">
  @csrf
  @method('PUT')
  <div class="mb-2">
    <label class="form-label">Name</label>
    <input class="form-control" name="name" value="{{ old('name',$owner->name) }}">
    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <div class="mb-2">
    <label class="form-label">Email</label>
    <input class="form-control" type="email" name="email" value="{{ old('email',$owner->email) }}">
    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <button class="btn btn-primary">Update</button>
  <a href="{{ route('admin.owners.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
