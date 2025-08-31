@extends('Layouts.adminheader')

@section('content')
<div class="container mt-4">
    <h3>Add New Category</h3>
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Add Category</button>
    </form>
</div>
@endsection
