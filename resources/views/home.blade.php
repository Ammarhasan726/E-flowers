@extends('layouts.app')

@section('title','Home')

@section('content')
  <div class="row mb-4">
    <div class="col-md-8">
      <div class="p-4 bg-light rounded">
        <h1>Welcome to Flower E-Shop</h1>
        <p>Fresh flowers delivered with love. Register now and receive a welcome coupon!</p>
        @guest
          <a href="{{ route('register') }}" class="btn btn-success">Register & Get Coupon</a>
        @else
          <div class="alert alert-info">A welcome coupon has been issued to your account and will be auto-applied at checkout.</div>
        @endguest
      </div>
    </div>
    <div class="col-md-4">
      <h5>Categories</h5>
      <ul class="list-group">
        @foreach(App\Models\category::where('is_active',true)->get() as $cat)
          <li class="list-group-item"><a href="{{ route('products.index', ['category' => $cat->id]) }}">{{ $cat->name }}</a></li>
        @endforeach
      </ul>
    </div>
  </div>

  <h3>Featured Products</h3>
  <div class="row">
    @foreach(App\Models\product::latest()->limit(6)->get() as $product)
      <div class="col-md-4 mb-4">
        @include('partials.product_card', ['product' => $product])
      </div>
    @endforeach
  </div>
@endsection
