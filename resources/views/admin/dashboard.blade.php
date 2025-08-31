@extends('Layouts.adminheader')

@section('content')
<div class="container-fluid mt-4">

    <!-- Dashboard Stats -->
    <div class="row text-center mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-primary">
        <div class="card-body">
            <h5 class="card-title">Products</h5>
            <p class="card-text display-6">{{ $products->count() }}</p>
            <div class="d-flex justify-content-center gap-2">
                <!-- Add new product -->
                <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-success">Add Products</a>
                <!-- View all products -->
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">List Products</a>
            </div>
        </div>
    </div>
</div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-success">
                <div class="card-body">
                    <h5 class="card-title">Categories</h5>
                    <p class="card-text display-6">{{ $categories->count() }}</p>
                    <!-- Correct route for adding category -->
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success">Add Category</a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-primary">List Category</a>

                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-info">
                <div class="card-body">
                    <h5 class="card-title">Orders</h5>
                    <p class="card-text display-6">{{ $orders->count() ?? 0 }}</p>
                    <a href="#" class="btn btn-sm btn-info">View Orders</a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <h5 class="card-title">Messages</h5>
                    <p class="card-text display-6">{{ $messages->count() ?? 0 }}</p>
                    <a href="{{ route('admin.messages') }}" class="btn btn-sm btn-warning">View Messages</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->






<footer>




</footer>

</div>
@endsection
