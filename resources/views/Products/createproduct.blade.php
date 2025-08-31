@extends('Layouts.adminheader')

@section('content')
<div class="container mt-4">
    <h3>Add New Product</h3>
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3 d-flex gap-2">
            <div>
                <label>Price</label>
                <input type="number" name="price" class="form-control" required>
                @error('price') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" required>
                @error('quantity') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mb-3 d-flex gap-2">
            <div style="flex:1">
                <label>Category</label>
                <select name="category_id" class="form-control">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div style="flex:1">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                @error('image') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
            @error('description') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>
@endsection
