@extends('layouts.app')

@section('title','Admin Dashboard')

@section('content')
  <h2>Admin Dashboard</h2>
  <div class="list-group">
    <a class="list-group-item" href="{{ route('admin.categories.index') }}">Manage Categories</a>
    <a class="list-group-item" href="{{ route('admin.products.index') }}">Manage Products</a>
  </div>
@endsection
