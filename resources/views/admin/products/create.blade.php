@extends('layouts.app')

@section('title','Create Product')

@section('content')
  <h2>Create Product</h2>
  <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3"><label>Name</label><input name="name" class="form-control"></div>
    <div class="mb-3"><label>Price</label><input name="price" class="form-control"></div>
    <div class="mb-3"><label>Category</label><select name="category_id" class="form-select"><option value="">None</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
    <div class="mb-3"><label>Stock</label><input name="stock" class="form-control"></div>
    <button class="btn btn-primary">Create</button>
  </form>
@endsection
