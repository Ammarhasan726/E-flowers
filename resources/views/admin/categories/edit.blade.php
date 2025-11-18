@extends('layouts.app')

@section('title','Edit Category')

@section('content')
  <h2>Edit Category</h2>
  <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3"><label>Name</label><input name="name" value="{{ $category->name }}" class="form-control"></div>
    <div class="mb-3">
      <label>Image</label>
      @if($category->image)<div class="mb-2"><img src="{{ asset('storage/'.$category->image) }}" style="height:80px"></div>@endif
      <input type="file" name="image" class="form-control">
    </div>
    <button class="btn btn-primary">Update</button>
  </form>
@endsection
