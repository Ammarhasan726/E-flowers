@extends('layouts.app')

@section('title','Shop')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Shop</h2>
    <form method="GET" action="{{ route('products.index') }}" class="d-flex">
      <input name="q" class="form-control form-control-sm me-2" placeholder="Search" value="{{ request('q') }}">
      <select name="category" class="form-select form-select-sm me-2">
        <option value="">All</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" @if(request('category') == $cat->id) selected @endif>{{ $cat->name }}</option>
        @endforeach
      </select>
      <button class="btn btn-sm btn-primary">Search</button>
    </form>
  </div>

  <div class="row">
    @forelse($products as $product)
      <div class="col-md-3 mb-4">
        @include('partials.product_card', ['product' => $product])
      </div>
    @empty
      <div class="col-12">No products found.</div>
    @endforelse
  </div>

  <div class="d-flex justify-content-center">{{ $products->links() }}</div>
@endsection
