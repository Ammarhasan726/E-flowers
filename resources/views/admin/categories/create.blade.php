@extends('layouts.app')

@section('title','Create Category')

@section('content')
  <h2>Create Category</h2>
  <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3"><label>Name</label><input name="name" class="form-control"></div>
    <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
    <button class="btn btn-primary">Create</button>
  </form>
@endsection
