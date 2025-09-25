@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="row">
  <div class="col-md-4">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('login.post') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label" for="remember">Remember me</label>
      </div>

      <button class="btn btn-primary w-100">Login</button>
    </form>

    <form method="post" action="{{ route('logout') }}" class="mt-2">
      @csrf
      <button class="btn btn-outline-secondary w-100">Logout</button>
    </form>
  </div>
</div>
@endsection
