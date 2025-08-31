@extends('layouts.produc')

@section('content')
<div class="container">
    <div class="row">
        @forelse ($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="single-product">
                    <div class="product-img">
                        <a href="{{ route('product.show', $product->id) }}">
                            <img src="{{ asset($product->image ?? 'assets/img/default.png') }}" alt="{{ $product->name }}">
                        </a>
                    </div>
                    <div class="product-content text-center mt-2">
                        <h4><a href="{{ route('product.show', $product->id) }}">{{ $product->name }}</a></h4>
                        <p>{{ number_format($product->price, 2) }} MAD</p>
                        <form action="{{ route('product.addToCart', $product->id) }}" method="POST">
                            @csrf
                            <input type="number" name="quantity" value="1" min="1" style="width:60px;">
                            <button type="submit" class="btn btn-success btn-sm mt-1">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-lg-12 text-center">
                <p>No products found.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
