@extends('layouts.app', ['title' => 'Edit Bill'])
@section('content')
<form method="post" action="{{ route('owner.bills.update',$bill) }}">
  @csrf @method('PUT')
  <div class="mb-2"><label>Flat</label>
    <select class="form-select" name="flat_id">@foreach($flats as $f)<option value="{{ $f->id }}" @selected($bill->flat_id==$f->id)>{{ $f->flat_number }}</option>@endforeach</select>
  </div>
  <div class="mb-2"><label>Category</label>
    <select class="form-select" name="bill_category_id">@foreach($categories as $c)<option value="{{ $c->id }}" @selected($bill->bill_category_id==$c->id)>{{ $c->name }}</option>@endforeach</select>
  </div>
  <div class="mb-2"><label>Month (YYYY-MM)</label><input class="form-control" name="month" value="{{ $bill->month }}"></div>
  <div class="mb-2"><label>Amount</label><input class="form-control" type="number" step="0.01" name="amount" value="{{ $bill->amount }}"></div>
  <div class="mb-2"><label>Status</label>
    <select class="form-select" name="status">
      <option value="paid" @selected($bill->status=='paid')>Paid</option>
      <option value="unpaid" @selected($bill->status=='unpaid')>Unpaid</option>
    </select>
  </div>
  <div class="mb-2"><label>Notes</label><textarea class="form-control" name="notes">{{ $bill->notes }}</textarea></div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
