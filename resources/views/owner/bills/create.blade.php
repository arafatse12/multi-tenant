@extends('layouts.app', ['title' => 'Create Bill'])
@section('content')
<form method="post" action="{{ route('owner.bills.store') }}">
  @csrf
  <div class="mb-2"><label>Flat</label>
    <select class="form-select" name="flat_id">@foreach($flats as $f)<option value="{{ $f->id }}">{{ $f->flat_number }}</option>@endforeach</select>
  </div>
  <div class="mb-2"><label>Category</label>
    <select class="form-select" name="bill_category_id">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
  </div>
  <div class="mb-2"><label>Month (YYYY-MM)</label><input class="form-control" name="month" placeholder="2025-09"></div>
  <div class="mb-2"><label>Amount</label><input class="form-control" type="number" step="0.01" name="amount"></div>
  <div class="mb-2"><label>Notes</label><textarea class="form-control" name="notes"></textarea></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
