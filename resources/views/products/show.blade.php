@extends('layouts.app')

@section('title', $product->name)

@section('content')
  <div class="row">
    <div class="col-md-6">
      @if($product->image)
        <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid" alt="{{ $product->name }}">
      @else
        <img src="https://via.placeholder.com/600x400?text=Flower" class="img-fluid">
      @endif
    </div>
    <div class="col-md-6">
      <h2>{{ $product->name }}</h2>
      <div class="mb-2">${{ number_format($product->price,2) }}</div>
      <p>{{ $product->description }}</p>

      <form method="POST" action="{{ route('cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="mb-2 d-flex align-items-center">
          <label class="me-2">Quantity</label>
          <input type="number" name="quantity" value="1" min="1" class="form-control form-control-sm" style="width:80px">
        </div>
        <button class="btn btn-primary">Add to Cart</button>
      </form>
    </div>
  </div>

  <hr>
  <h4>Reviews</h4>
  <div>
    @foreach($product->reviews()->where('approved', true)->latest()->get() as $rev)
      <div class="border rounded p-2 mb-2">
        <strong>{{ $rev->user?->name ?? 'Guest' }}</strong> — <span class="text-muted">{{ $rev->created_at->diffForHumans() }}</span>
        <div>Rating: {{ $rev->rating }}/5</div>
        <div>{{ $rev->comment }}</div>
      </div>
    @endforeach
  </div>

  @auth
    <hr>
    <h5>Leave a review</h5>
    <form method="POST" action="{{ route('reviews.store', $product->id) }}">
      @csrf
      <div class="mb-2">
        <label>Rating</label>
        <select name="rating" class="form-select">
          @for($i=5;$i>=1;$i--)
            <option value="{{ $i }}">{{ $i }}</option>
          @endfor
        </select>
      </div>
      <div class="mb-2">
        <label>Comment</label>
        <textarea name="comment" class="form-control"></textarea>
      </div>
      <button class="btn btn-primary">Submit Review</button>
    </form>
  @else
    <div class="alert alert-info">Please <a href="{{ route('login') }}">login</a> to leave a review.</div>
  @endauth
@endsection
