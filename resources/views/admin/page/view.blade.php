@extends('admin.layout.app')

@section('content')

<style>
    .entry {
        margin-bottom: 20px;
        padding: 20px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        background-color: #f8f9fa;
    }

    .remove-btn {
        color: red;
        cursor: pointer;
        font-weight: bold;
        margin-top: 10px;
        display: inline-block;
    }

    .form-inline>* {
        margin-right: 10px;
        margin-bottom: 10px;
    }
</style>

<div class="container mt-5" style="margin-right: 100px;">
    <h2 class="mb-4">Dynamic Form Builder</h2>

    <form action="{{ route('form.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label><strong>Section Name</strong></label>
            <input type="text" name="section_name" class="form-control" placeholder="Enter section name" required>
        </div>

     

        <div class="form-group mb-4">
            <label for="type_selector"><strong>Select Form Type:</strong></label>
            <select id="type_selector" class="form-control">
                <option value="">-- Select --</option>
                <option value="category">Category</option>
                <option value="product">Product</option>
            </select>
        </div>

        <input type="hidden" name="type_selector" id="type_selector_hidden">

        <div id="form_container"></div>

        <button type="submit" class="btn btn-primary mt-4">Submit</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#type_selector').change(function() {
            let type = $(this).val();
            $('#type_selector_hidden').val(type);
            $('#form_container').empty();
            if (type === 'category') {
                addCategoryForm();
            } else if (type === 'product') {
                addProductForm();
            }
        });

        function addCategoryForm() {
            let html = `
                <h3 class="mb-3">Category Section</h3>
                <div id="category_wrapper">
                    <div class="entry">
                        <div class="form-group">
                            <label>Category Name</label>
                            <input type="text" name="category_name[]" class="form-control" placeholder="Category Name" required>
                        </div>
                        <div class="form-group">
                            <label>Category Image</label>
                            <input type="file" name="category_image[]" class="form-control-file" required>
                        </div>
                        <button type="button" class="add_category_btn btn btn-sm btn-success mt-2">Add More</button>
                    </div>
                </div>
            `;
            $('#form_container').html(html);
        }

        function addProductForm() {
            let html = `
                <h3 class="mb-3">Product Section</h3>
                <div id="product_wrapper">
                    <div class="entry">
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" name="product_name[]" class="form-control" placeholder="Product Name" required>
                        </div>
                        <div class="form-group">
                            <label>Product Photo</label>
                            <input type="file" name="product_photo[]" class="form-control-file" required>
                        </div>
                        <div class="form-group">
                            <label>Price</label>
                            <input type="number" name="price[]" class="form-control" placeholder="Price" required>
                        </div>
                        <div class="form-group">
                            <label>Sale Price</label>
                            <input type="number" name="sale_price[]" class="form-control" placeholder="Sale Price" required>
                        </div>
                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="qty[]" class="form-control" placeholder="Quantity" required>
                        </div>
                        <div class="form-group">
                            <label>Tax</label>
                            <textarea name="tax[]" class="form-control" placeholder="Tax" required></textarea>
                        </div>
                        <button type="button" class="add_product_btn btn btn-sm btn-success mt-2">Add More</button>
                    </div>
                </div>
            `;
            $('#form_container').html(html);
        }

        $(document).on('click', '.add_category_btn', function() {
            let html = `
                <div class="entry">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="category_name[]" class="form-control" placeholder="Category Name" required>
                    </div>
                    <div class="form-group">
                        <label>Category Image</label>
                        <input type="file" name="category_image[]" class="form-control-file" required>
                    </div>
                    <span class="remove-btn">Remove</span>
                </div>`;
            $('#category_wrapper').append(html);
        });

        $(document).on('click', '.add_product_btn', function() {
            let html = `
                <div class="entry">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name[]" class="form-control" placeholder="Product Name" required>
                    </div>
                    <div class="form-group">
                        <label>Product Photo</label>
                        <input type="file" name="product_photo[]" class="form-control-file" required>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" name="price[]" class="form-control" placeholder="Price" required>
                    </div>
                    <div class="form-group">
                        <label>Sale Price</label>
                        <input type="number" name="sale_price[]" class="form-control" placeholder="Sale Price" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description[]" class="form-control" placeholder="Description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="qty[]" class="form-control" placeholder="Quantity" required>
                    </div>
                    <div class="form-group">
                        <label>Tax</label>
                        <textarea name="tax[]" class="form-control" placeholder="Tax" required></textarea>
                    </div>
                    <span class="remove-btn">Remove</span>
                </div>`;
            $('#product_wrapper').append(html);
        });

        $(document).on('click', '.remove-btn', function() {
            $(this).closest('.entry').remove();
        });
    });
</script>

@endsection