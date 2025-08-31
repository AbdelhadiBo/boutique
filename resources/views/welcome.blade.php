@extends('Layouts.master')

@section('content')
<div class="product-section mt-150 mb-150">
    <div class="container">
        <!-- Titre de la section -->
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">
                    <h3><span class="orange-text">Our</span> Categories</h3>
                </div>
            </div>
        </div>

        <!-- Liste des catégories -->
        <div class="row">
            @forelse ($categories as $item)
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4 text-center">
                    <div class="single-product-item shadow-sm p-3 rounded">
                        <div class="product-image mb-3">
                            <a href="{{ url('/product/' . $item->id) }}">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="img-fluid">
                            </a>
                        </div>
                        <h4>{{ $item->name }}</h4>
                        <p>{{ $item->description }}</p>
                        <a href="{{ url('/product/' . $item->id) }}" class="btn btn-primary btn-sm mt-2">View Products</a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No categories found.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
