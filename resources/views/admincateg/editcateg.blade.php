@extends('layouts.adminheader')

@section('content')
<div class="container mt-4">
    <h2>Edit Category</h2>
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.categories.update', ['id' => $category->id]) }}">
        @csrf
        @method('PUT') <!-- Specify PUT method for updating -->

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            <br>
            <!-- Display the existing image if available -->
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" width="100">
            @endif
        </div>

        <button type="submit" class="btn btn-warning">Update Category</button>
    </form>
</div>
@endsection
