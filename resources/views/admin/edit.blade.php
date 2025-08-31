@extends('Layouts.adminheader')

@section('content')
<div class="container mt-4">
    <h2>Edit Product</h2>
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.update', $product->id) }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
        </div>
        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
        </div>


        <p  style="display: flex">
            <label>Category</label>
            <select style="width: 50%" class="form-control" name="category_id" id="category_id">
                @foreach ($allcategories as $item)
                    <option value="{{ $item->id }}"
                        {{ $item->id == $product->category_id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </p>


        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            <br>
            <img src="{{ asset($product->image) }}" width="100">
        </div>
        <button type="submit" class="btn btn-warning">Update Product</button>
    </form>
</div>
@endsection
