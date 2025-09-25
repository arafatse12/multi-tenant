@extends('layouts.app', ['title' => 'Edit Flat'])
@section('content')
<form method="post" action="{{ route('owner.flats.update',$flat) }}">
  @csrf @method('PUT')
  <div class="mb-2"><label>Flat Number</label><input class="form-control" name="flat_number" value="{{ $flat->flat_number }}"></div>
  <div class="mb-2"><label>Owner Name</label><input class="form-control" name="owner_name" value="{{ $flat->owner_name }}"></div>
  <div class="mb-2"><label>Owner Contact</label><input class="form-control" name="owner_contact" value="{{ $flat->owner_contact }}"></div>
  <div class="mb-2"><label>Owner Email</label><input class="form-control" name="owner_email" type="email" value="{{ $flat->owner_email }}"></div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
