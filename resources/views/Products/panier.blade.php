@extends('Layouts.singprod')

@section('content')

<div class="cart-section mt-150 mb-150">
    <div class="container">
        <div class="row">
            <!-- Cart Table -->
            <div class="col-lg-8 col-md-12">
                <div class="cart-table-wrap">
                    <table class="cart-table">
                        <thead class="cart-table-head">
                            <tr class="table-head-row">
                                <th class="product-remove"></th>
                                <th class="product-image">Product Image</th>
                                <th class="product-name">Name</th>
                                <th class="product-price">Price</th>
                                <th class="product-quantity">Quantity</th>
                                <th class="product-total">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('cart') as $id => $product)
                                <tr class="table-body-row">
                                    <!-- Remove Button -->
                                    <td class="product-remove">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('POST') <!-- Use POST method for deletion -->
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="far fa-window-close"></i>
                                            </button>
                                        </form>
                                    </td>
                                  
                                    <!-- Product Image -->
                                    <td class="product-image">
                                        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" style="max-width: 50px; max-height: 50px;">
                                    </td>
                                  
                                    <!-- Product Name -->
                                    <td class="product-name">{{ $product['name'] }}</td>
                                  
                                    <!-- Product Price -->
                                    <td class="product-price">{{ $product['price'] }} DH</td>
                                  
                                    <!-- Quantity Input -->
                                    <td class="product-quantity">
                                        <input type="number" value="{{ $product['quantity'] }}" class="form-control" min="1" max="100" disabled>
                                    </td>
                                  
                                    <!-- Product Total -->
                                    <td class="product-total">{{ $product['price'] * $product['quantity'] }} DH</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Total Section -->
            <div class="col-lg-4">
                <div class="total-section">
                    <table class="total-table">
                        <thead class="total-table-head">
                            <tr class="table-total-row">
                                <th>Total</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="total-data">
                                <td><strong>Subtotal: </strong></td>
                                <td>{{ $subtotal = array_sum(array_column(session('cart'), 'price')) }} DH</td>
                            </tr>
                            <tr class="total-data">
                                <td><strong>Shipping: </strong></td>
                                <td>45 DH</td> <!-- Static Shipping Cost, adjust as needed -->
                            </tr>
                            <tr class="total-data">
                                <td><strong>Total: </strong></td>
                                <td>{{ $subtotal + 45 }} DH</td> <!-- Total including shipping -->
                            </tr>
                        </tbody>
                    </table>
                    <div class="cart-buttons">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
