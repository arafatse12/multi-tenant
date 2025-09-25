@extends('layouts.app', ['title' => 'Demo Login'])
@section('content')
<div class="d-flex gap-3">
  <a class="btn btn-primary" href="{{ url('/demo/login-owner') }}">Login as Owner</a>
  <a class="btn btn-secondary" href="{{ url('/demo/login-admin') }}">Login as Admin</a>
  <a class="btn btn-outline-danger" href="{{ url('/demo/logout') }}">Logout</a>
</div>
@endsection
