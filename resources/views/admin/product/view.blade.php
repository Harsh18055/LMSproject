@extends('admin.layout.app')

@section('content')

<div class="main-wrapper">
    <!-- Main Content -->
    <div class="main-content d-flex flex-column flex-md-row">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <!-- Card -->
                    <div class="card bg-transparent">
                        <!-- Contact Header -->
                        <div class="contact-header d-flex align-items-sm-center media flex-column flex-sm-row bg-white mb-30">
                            <div class="contact-header-left media-body d-flex align-items-center mr-4">
                                <!-- Add New Contact Btn -->
                                   <div class="add-new-contact mr-20" style="    background: #e9e7ff;padding: 12px;border-radius: 20px;">
                     
                                    <a href="#" data-toggle="modal" data-target="#contactAddModal">
                                      Add lead <i class="icofont-ui-add ml-2"></i>
                                             
                                    </a>
                                </div>
                                <!-- End Add New Contact Btn -->


                            </div>

                            <div class="contact-header-right d-flex align-items-center justify-content-end mt-3 mt-sm-0">
                                <!-- Grid -->
                                <div class="grid">
                                    <a href="contact-grid.html"><img src="../../../assets/img/svg/grid-icon.svg" alt="" class="svg"></a>
                                </div>
                                <!-- End Grid -->

                                <!-- Starred -->
                                <div class="star">
                                    <a href="#"><img src="../../../assets/img/svg/star.svg" alt="" class="svg"></a>
                                </div>
                                <!-- End Starred -->

                                <!-- Delete Mail -->

                                <!-- End Delete Mail -->

                                <!-- Pagination -->
                                <div class="pagination style--two d-flex flex-column align-items-center ml-n2">
                                    <ul class="list-inline d-inline-flex align-items-center">
                                        <li><a href="#">
                                                <img src="../../../assets/img/svg/left-angle.svg" alt="" class="svg">
                                            </a></li>
                                        <li><a href="#" class="current">
                                                <img src="../../../assets/img/svg/right-angle.svg" alt="" class="svg">
                                            </a></li>
                                    </ul>
                                </div>
                                <!-- End Pagination -->
                            </div>
                        </div>
                        <!-- End Contact Header -->


                        <div class="table-responsive">
                            <!-- Invoice List Table -->




                            <table class="contact-list-table text-nowrap bg-white">

                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Product Name</th>
                                        <th>Product Photo</th>
                                        <th>Price</th>
                                        <th>Sale Price</th>
                                        <th>Description</th>
                                        <th>qty</th>
                                        <th>tax</th>
                                        @if ($productPermission && $productPermission->can_edit || $productPermission && $productPermission->can_delete)
                                        <th>Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $product)
                                    <tr>
                                        @if ($productPermission && $productPermission->can_view)
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->product_name }}</td>
                                        <td>
                                            @if($product->product_photo)
                                            <img src="{{ asset('storage/' . $product->product_photo) }}" alt="Product Image" width="50">
                                            @else
                                            No Image
                                            @endif
                                        </td>

                                        <td>{{ $product->price }}</td>
                                        <td>{{ $product->sale_price ?? '-' }}</td>
                                        <td>{{ $product->description }}</td>
                                        <td>{{ $product->qty }}</td>
                                        <td>{{ $product->tax }}</td>
                                        @endif
                                        <td class="actions">
                                            @if ($productPermission && $productPermission->can_edit)
                                            <span class="contact-edit" data-toggle="modal" data-target="#productEditModal{{ $product->id }}">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="Edit" class="svg">
                                            </span>
                                            @endif
                                            @if ($productPermission && $productPermission->can_delete)
                                            <form action="{{ route('products.delete', $product->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete">
                                                    <img src="{{ asset('demo/assets/img/svg/c-close.svg') }}" alt="Delete" class="svg">
                                                </button>
                                            </form>
                                            @endif

                                        </td>
                                    </tr>

                                    <!-- Modal for Each Admin -->
                                    <div id="productEditModal{{ $product->id }}" class="modal fade">
                                        <div class="modal-dialog modal-dialog-centered">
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

                                                                    @if ($product->product_photo)
                                                                    <img src="{{ asset('storage/' . $product->product_photo) }}" alt="Product Image" width="100" class="mb-2">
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
                                                                    <label class="bold black mb-2">Qty</label>
                                                                    <input type="number" name="qty" class="theme-input-style" value="{{ $product->qty }}">

                                                                </div>
                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Tax</label>
                                                                    <input type="number" name="tax" class="theme-input-style" value="{{ $product->tax }}">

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

                                </tbody>

                            </table>
                            <!-- End Invoice List Table -->
                        </div>
                    </div>
                    <!-- End Card -->

                    <!-- Contact Add New PopUp -->
                    @if ($productPermission && $productPermission->can_create)
                    <div id="contactAddModal" class="modal fade">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <!-- Modal Body -->
                                <div class="modal-body">
                                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">

                                        @csrf

                                        <div class="contact-account-setting media-body">
                                            <h4 class="mb-4">Add New Product</h4>

                                            <div class="mb-4">
                                                <label class="bold black mb-2">Product Name</label>
                                                <input type="text" name="product_name" class="theme-input-style" placeholder="Enter product name">
                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2">Product Photo</label>
                                                <input type="file" name="product_photo" class="theme-input-style">
                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2">Price</label>
                                                <input type="number" step="0.01" name="price" class="theme-input-style" placeholder="Enter price">
                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2">Sale Price</label>
                                                <input type="number" step="0.01" name="sale_price" class="theme-input-style" placeholder="Enter sale price (optional)">
                                            </div>

                                               <div class="mb-4">
                                                <label class="bold black mb-2">qty</label>
                                                <input type="number" name="qty" class="theme-input-style" step="1" placeholder="Enter quantity">

                                            </div>
                                            <div class="mb-4">
                                                <label class="bold black mb-2">tax</label>
                                                <input type="number" name="tax" class="theme-input-style" step="0.01" placeholder="Enter tax">

                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2">Description</label>
                                                <textarea name="description" class="theme-input-style" placeholder="Enter description"></textarea>
                                            </div>




                                         

                                            <div>
                                                <button type="submit" class="btn mr-4">Save Product</button>
                                                <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                                            </div>

                                        </div>
                                    </form>
                                </div>
                                <!-- End Modal Body -->
                            </div>
                        </div>

                    </div>
                    @endif
                    <!-- End Contact Add New PopUp -->


                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Main Content -->

@endsection