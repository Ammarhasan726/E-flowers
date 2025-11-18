@extends('layouts.app')

@section('title','Categories')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Categories</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">New Category</a>
  </div>
  <table class="table">
    <thead><tr><th>Name</th><th>Image</th><th></th></tr></thead>
    <tbody>
      @foreach($categories as $cat)
        <tr>
          <td>{{ $cat->name }}</td>
          <td>@if($cat->image)<img src="{{ asset('storage/'.$cat->image) }}" style="height:50px">@endif</td>
          <td>
            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-secondary">Edit</a>
            <form method="POST" action="{{ route('admin.categories.destroy',$cat->id) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $categories->links() }}
@endsection
