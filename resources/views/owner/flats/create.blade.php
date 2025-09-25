@extends('layouts.app', ['title' => 'Create Flat'])
@section('content')
<form method="post" action="{{ route('owner.flats.store') }}">
  @csrf
  <div class="mb-2"><label>Flat Number</label><input class="form-control" name="flat_number"></div>
  <div class="mb-2"><label>Owner Name</label><input class="form-control" name="owner_name"></div>
  <div class="mb-2"><label>Owner Contact</label><input class="form-control" name="owner_contact"></div>
  <div class="mb-2"><label>Owner Email</label><input class="form-control" name="owner_email" type="email"></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
