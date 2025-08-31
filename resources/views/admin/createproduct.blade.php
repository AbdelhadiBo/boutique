@extends('Layouts.adminheader')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Add</span> Products</h3>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div class="contact-form">

                        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}">
                            @csrf
                            <p>
                                <input type="text" placeholder="Name" name="name" id="name" required>
                                <span>
                                    @error('name')
                                        <strong>{{ $message }}</strong>
                                    @enderror
                                </span>
                            </p>
                            <p style="display: flex">

                                <input type="number" style="width: 50%" placeholder="price" name="price" id="price"
                                    required>
                                    <input type="number" style="width: 50%" placeholder="Quantity" name="quantity" id="quantity" required>

                            </p>
                            <p style="display: flex">

                                <select style="width: 50%" class="form-control" name="category_id" id="category_id">

                                    @foreach ($categories as $item)
                                    <option value="{{ $item->id }}">
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>


                                <input style="width:50%" class='form-control' type="file" placeholder="Image" name="image" id="image">
                            </p>

                            <p>
                                <textarea name="description" id="description" cols="30" rows="10" placeholder="description"></textarea>
                            </p>






                            <p><input type="submit" value="Add"></p>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
