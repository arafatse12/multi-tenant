@extends('layouts.app', ['title' => 'Owner Details'])
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">{{ $owner->name }}</h5>
    <p class="card-text mb-1"><strong>Email:</strong> {{ $owner->email }}</p>
    <p class="card-text"><strong>Roles:</strong> {{ implode(', ', $owner->getRoleNames()->toArray()) }}</p>
    <a href="{{ route('admin.owners.edit',$owner) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('admin.owners.index') }}" class="btn btn-secondary">Back</a>
  </div>
</div>
@endsection
