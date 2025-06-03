@extends('admin.layout.app')

@section('content')

<div class="main-wrapper">
    <div class="main-content d-flex flex-column flex-md-row">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <!-- Card -->
                    <div class="card bg-transparent">
                        <!-- Product Grid -->
                        <div class="row">
                            @foreach($products as $product)
                            <div class="col-md-4 col-sm-6 mb-4">
                                <div class="card product-card shadow-sm" style="border-radius: 15px; overflow: hidden; transition: all 0.3s ease;">
                                    <div class="card-body d-flex flex-column p-4">
                                        <!-- Product Image -->
                                        <div class="product-image mb-3 text-center">
                                            @if($product->product_photo)
                                            <img src="{{ asset('storage/' . $product->product_photo) }}" alt="Product Image" class="img-fluid" style="max-width: 100%; height: 200px; object-fit: cover; border-radius: 10px;">
                                            @else
                                            <p>No Image</p>
                                            @endif
                                        </div>

                                        <!-- Product Name -->
                                        <h5 class="product-name mt-3 mb-2" style="font-size: 18px; font-weight: 600; color: #333;">Product Name: {{ $product->product_name }}</h5>

                                        <!-- Price -->
                                        <p class="product-price mb-2" style="font-size: 16px; color: #28a745; font-weight: 600;">Price: {{ number_format($product->price, 2) }}</p>

                                        <!-- Sale Price -->
                                        <p class="product-sale-price mb-2" style="font-size: 14px; color: grey; ">Sale Price: {{ number_format($product->sale_price, 2) }}</p>

                                        <!-- Product Description -->
                                        <p class="product-description mb-3" style="font-size: 14px; color: #555; flex-grow: 1; text-overflow: ellipsis; white-space: nowrap; overflow: hidden;" title="{{ $product->description }}">
                                            Description: {{($product->description) }}
                                        </p>


                                        <!-- Product Actions (Edit/Delete) -->
                                        <div class="product-actions mt-auto ">
                                            <span class="contact-edit" data-toggle="modal" data-target="#productEditModal{{ $product->id }}">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="" class="svg">
                                            </span>
                                            <form action="{{ route('products.delete', $product->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete">
                                                    <img src="{{ asset('demo/assets/img/svg/c-close.svg') }}" alt="Delete" class="svg">
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
@foreach($products as $product)
<div id="productEditModal{{ $product->id }}" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="media flex-column flex-sm-row">
                        <div class="contact-account-setting media-body">
                            <h4 class="mb-4">Edit Product</h4>

                            <div class="mb-4">
                                <label class="bold black mb-2">Product Name</label>
                                <input type="text" name="product_name" class="theme-input-style" value="{{ $product->product_name }}">
                            </div>

                            <div class="mb-4">
                                <label class="bold black mb-2">Product Photo</label><br>
                                @if($product->product_photo)
                                <img src="{{ asset('storage/' . $product->product_photo) }}" alt="Product Image" class="mb-2" width="100">
                                @else
                                <p>No Image</p>
                                @endif
                                <input type="file" name="product_photo" class="theme-input-style">
                            </div>

                            <div class="mb-4">
                                <label class="bold black mb-2">Price</label>
                                <input type="number" step="0.01" name="price" class="theme-input-style" value="{{ $product->price }}">
                            </div>

                            <div class="mb-4">
                                <label class="bold black mb-2">Sale Price</label>
                                <input type="number" step="0.01" name="sale_price" class="theme-input-style" value="{{ $product->sale_price }}">
                            </div>

                            <div class="mb-4">
                                <label class="bold black mb-2">Description</label>
                                <textarea name="description" class="theme-input-style">{{ $product->description }}</textarea>
                            </div>

                            <div>
                                <button type="submit" class="btn mr-4">Save Changes</button>
                                <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection