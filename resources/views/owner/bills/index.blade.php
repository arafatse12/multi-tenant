@extends('layouts.app', ['title' => 'Bills'])
@section('content')
<a href="{{ route('owner.bills.create') }}" class="btn btn-primary mb-3">Create Bill</a>
<table class="table table-bordered">
  <thead><tr><th>#</th><th>Flat</th><th>Category</th><th>Month</th><th>Amount</th><th>Due CF</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  @foreach($bills as $b)
    <tr>
      <td>{{ $b->id }}</td>
      <td>{{ $b->flat->flat_number }}</td>
      <td>{{ $b->category->name }}</td>
      <td>{{ $b->month }}</td>
      <td>{{ number_format($b->amount,2) }}</td>
      <td>{{ number_format($b->due_carry_forward,2) }}</td>
      <td><span class="badge bg-{{ $b->status=='paid'?'success':'warning' }}">{{ $b->status }}</span></td>
      <td>
        @if($b->status=='unpaid')
          <form method="post" action="{{ route('owner.bills.pay',$b) }}" style="display:inline">
            @csrf <button class="btn btn-sm btn-success">Mark Paid</button>
          </form>
        @endif
        <a class="btn btn-sm btn-secondary" href="{{ route('owner.bills.edit',$b) }}">Edit</a>
        <form method="post" action="{{ route('owner.bills.destroy',$b) }}" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $bills->links() }}
@endsection
