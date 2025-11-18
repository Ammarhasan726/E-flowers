@extends('layouts.app')

@section('title','Products')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Products</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">New Product</a>
  </div>
  <table class="table">
    <thead><tr><th>Name</th><th>Category</th><th>Price</th><th></th></tr></thead>
    <tbody>
      @foreach($products as $p)
        <tr>
          <td>{{ $p->name }}</td>
          <td>{{ $p->category?->name }}</td>
          <td>${{ number_format($p->price,2) }}</td>
          <td>
            <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm btn-secondary">Edit</a>
            <form method="POST" action="{{ route('admin.products.destroy',$p->id) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $products->links() }}
@endsection
