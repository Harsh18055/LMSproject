@extends('admin.layout.app')

@section('content')
@include('admin.alert') 
<div class="main-wrapper">
    <div class="main-content d-flex flex-column flex-md-row">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <!-- Bill List Card -->
                    <div class="card bg-transparent">
                        <h4 class="p-3">Bills Summary</h4>
                        <div class="table-responsive">
                            <table class="contact-list-table text-nowrap bg-white">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Owner Name</th>
                                        <th>Phone</th>
                                        <th>Action</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bills as $bill)
                                    <tr>
                                        <td>{{ $bill->id }}</td>
                                        <td>{{ $bill->owner_name }}</td>
                                        <td>{{ $bill->phone }}</td>
                                        <td>
                                            <!-- View Button for each bill -->
                                            <button class="btn btn-info mr-3" data-bs-toggle="modal" data-bs-target="#viewModal{{ $bill->id }}">View</button>
                                            <span class="contact-edit" data-toggle="modal" data-target="#editModal{{ $bill->id }}">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="" class="svg">
                                            </span>

                                            <form action="{{ route('bills.destroy', $bill->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this bill?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete">
                                                    <img src="{{ asset('demo/assets/img/svg/c-close.svg') }}" alt="Delete" class="svg">
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @foreach($bills as $bill)
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $bill->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $bill->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('bills.update', $bill->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editModalLabel{{ $bill->id }}">Edit Bill ID: {{ $bill->id }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="owner_name{{ $bill->id }}" class="form-label">Owner Name</label>
                                            <input type="text" class="form-control" name="owner_name" id="owner_name{{ $bill->id }}" value="{{ $bill->owner_name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="phone{{ $bill->id }}" class="form-label">Phone</label>
                                            <input type="text" class="form-control" name="phone" id="phone{{ $bill->id }}" value="{{ $bill->phone }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button  class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach

                    <!-- Modal for showing Bill Product Details -->
                    @foreach($bills as $bill)
                    <div class="modal fade" id="viewModal{{ $bill->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $bill->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="viewModalLabel{{ $bill->id }}">Bill ID: {{ $bill->id }} - Products</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Tax</th>
                                                <th>Total</th>

                                                <th>Product Photo</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bill->billProducts as $product)
                                            <tr>
                                                <td>{{ $product->product_name }}</td>
                                                <td>{{ number_format($product->price, 2) }}</td>
                                                <td>{{ $product->qty }}</td>
                                                <td>{{ number_format($product->tax, 2) }}</td>
                                                <td>{{ number_format($product->total, 2) }}</td>



                                                <td>
                                                    @if($product->product_photo)
                                                    <img src="{{ asset('storage/' . $product->product_photo) }}" alt="Product Image" width="50">
                                                    @else
                                                    No Image
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button class="btn btn-success">
                                        <a href="{{ route('generate-pdf', $bill->id) }}" target="_blank" style="color: white;">Download PDF</a>
                                    </button>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
<!-- Include Bootstrap JS (Ensure this is at the end of your body tag or after the jQuery script) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

@endsection