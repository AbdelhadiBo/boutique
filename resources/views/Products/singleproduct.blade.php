@extends('Layouts.singprod')

@section('content')

<div class="single-product mt-150 mb-150">
    <div class="container">
        <div class="row align-items-center">
            <!-- Image du produit -->
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="single-product-img shadow rounded overflow-hidden">
                    <img src="{{ asset($product->image) }}"
                         alt="{{ $product->name }}"
                         class="img-fluid"
                         style="width: 100%; height: auto; object-fit: cover;">
                </div>
            </div>

            <!-- Détails du produit -->
            <div class="col-md-6">
                <div class="single-product-content">
                    <h2 class="font-weight-bold mb-3">{{ $product->name }}</h2>

                    <h5 class="text-muted">Prix :</h5>
                    <p class="h4 text-primary font-weight-bold mb-4">{{ number_format($product->price, 2, ',', ' ') }} MAD</p>
                    <hr>

                    <h5 class="text-muted">Description :</h5>
                    <p class="text-secondary mb-4" style="white-space: pre-line;">{{ $product->description }}</p>
                    <hr>

                    <!-- Formulaire d'achat -->
                    <form action="{{ route('product.addToCart', $product->id) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="form-group d-flex align-items-center gap-3">
                            <label for="quantity" class="mb-0 font-weight-semibold">Quantité :</label>
                            <input type="number" name="quantity" id="quantity" class="form-control w-25" min="1" value="{{ old('quantity', 1) }}" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg rounded-pill w-100">
                            <i class="fas fa-shopping-cart mr-2"></i> Ajouter au panier
                        </button>
                    </form>

                    <!-- Catégorie du produit -->
                    <p class="mb-0"><strong>Catégorie :</strong> <span class="badge badge-info">{{ $product->category->name }}</span></p>

                    <!-- Partage (optionnel) -->
                    <!--
                    <div class="mt-4">
                        <h6>Partager :</h6>
                        <a href="#" class="btn btn-outline-primary btn-sm mr-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-info btn-sm mr-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-danger btn-sm"><i class="fab fa-instagram"></i></a>
                    </div>
                    -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
