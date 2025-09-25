@extends('layouts.app', ['title' => 'Create Tenant'])
@section('content')
<form method="post" action="{{ route('admin.tenants.store') }}">
  @csrf
  <div class="mb-2"><label>Name</label><input class="form-control" name="name"></div>
  <div class="mb-2"><label>Contact</label><input class="form-control" name="contact"></div>
  <div class="mb-2"><label>Email</label><input class="form-control" name="email" type="email"></div>
  <div class="mb-2"><label>Building</label>
    <select class="form-select" name="building_id">
      @foreach($buildings as $b)
        <option value="{{ $b->id }}">{{ $b->name }} (Owner: {{ $b->owner->name }})</option>
      @endforeach
    </select>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
