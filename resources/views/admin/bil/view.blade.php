@extends('admin.layout.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    .dropdown-suggestions,
    .dropdown-suggestions2 {
        position: absolute;
        background-color: #fff;
        border: 1px solid #ccc;
        z-index: 999;
        max-height: 150px;
        overflow-y: auto;
        display: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 4px;
    }

    .dropdown-suggestions {
        width: 88%;
    }

    .dropdown-suggestions2 {
        width: 100%;
        margin-top: 100px;
    }

    .dropdown-suggestions div,
    .dropdown-suggestions2 div {
        padding: 10px;
        cursor: pointer;
    }

    .dropdown-suggestions div:hover,
    .dropdown-suggestions2 div:hover {
        background-color: #f1f1f1;
    }

    .product-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
        align-items: center;
    }

    .product-row input {
        flex: 1 1 auto;
    }

    .grand-total {
        text-align: right;
        font-weight: bold;
    }

    img.preview {
        max-height: 40px;
        max-width: 100px;
    }
</style>

<div class="main-content">
    <div class="container-fluid" style="width: 155%;">
        <div class="row justify-content-start">
            <div class="col-lg-6">
                <div class="form-element py-30 vertical-form mb-30">
                    <h4 class="font-20 mb-30">Product Details</h4>

                    <div class="form-group">
                        <label class="font-14 bold mb-2">Owner Name</label>
                        <input type="text" id="owner_input" class="form-control" placeholder="Search or select owner..." oninput="filterOwners()" style="width: 100%">
                        <div id="suggestions" class="dropdown-suggestions"></div>
                    </div>

                        <form id="lead-form" class="mt-4" enctype="multipart/form-data">
                            <div class="form-group">
                                <label class="font-14 bold mb-2">Email</label>
                                <input type="text" id="email" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label class="font-14 bold mb-2">Business Name</label>
                                <input type="text" id="business_name" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label class="font-14 bold mb-2">Phone</label>
                                <input type="text" id="phone" class="form-control" readonly>
                            </div>
                        </form>

                    <h4 class="font-20 mb-30">Products</h4>
                    <div id="product-container"></div>
                    <button type="button" class="btn btn-primary mt-2" onclick="addProductRow()">+ Add Product</button>

                    <div class="form-group mt-4">

                        <span id="grand-total" class="form-control-plaintext" style="text-align: right;">Grand Total: 0.00</span>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                     
                        <button type="button" class="btn btn-success" onclick="submitBill()">Submit Bill</button>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    const detailsUrl = @json(route('lead.details'));
    const leads = @json($leads -> pluck('owner_name'));
    const productUrl = @json(route('product.details'));
    const ownerInput = document.getElementById('owner_input');
    const suggestionsBox = document.getElementById('suggestions');
    let productIndex = 0;

    ownerInput.addEventListener('input', function() {
        if (ownerInput.value === '') clearFormFields();
    });

    function filterOwners() {
        const inputValue = ownerInput.value.toLowerCase();
        suggestionsBox.innerHTML = '';
        if (inputValue.length > 0) {
            const filteredOwners = leads.filter(owner => owner.toLowerCase().includes(inputValue));
            if (filteredOwners.length > 0) {
                suggestionsBox.style.display = 'block';
                filteredOwners.forEach(owner => {
                    const suggestion = document.createElement('div');
                    suggestion.textContent = owner;
                    suggestion.onclick = () => selectOwner(owner);
                    suggestionsBox.appendChild(suggestion);
                });
            } else {
                suggestionsBox.style.display = 'none';
            }
        } else {
            suggestionsBox.style.display = 'none';
        }
    }

    function selectOwner(owner) {
        ownerInput.value = owner;
        suggestionsBox.innerHTML = '';
        suggestionsBox.style.display = 'none';
        getLeadDetails();
    }

    function getLeadDetails() {
        const selectedOwner = ownerInput.value;
        if (!selectedOwner) {
            clearFormFields();
            return;
        }
        fetch(`${detailsUrl}?owner_name=${encodeURIComponent(selectedOwner)}`, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) return alert(data.error);
                $('#email').val(data.email);
                $('#business_name').val(data.business_name);
                $('#phone').val(data.phone);
            })
            .catch(err => console.error('Fetch error:', err));
    }

    function clearFormFields() {
        $('#email, #business_name, #phone').val('');
    }

    window.addProductRow = function() {
        const rowId = `product-row-${productIndex}`;
        const rowHtml = `
        <div class="product-row" id="product-row-${productIndex}">
    <input type="text" class="form-control product-name" id="product-name-${productIndex}" placeholder="Product Name" oninput="searchProduct(this, ${productIndex})" style="width: 10%;">
    <div class="dropdown-suggestions2" id="suggestions-${productIndex}"></div>
    <img id="img-preview-${productIndex}" class="preview" src="" style="display: none;">
    <input type="hidden" id="photo-${productIndex}">
    <input type="number" class="form-control" id="price-${productIndex}" placeholder="Price" readonly style="width: 10%;">
    <input type="number" class="form-control" id="qty-${productIndex}" value="1" min="1" onchange="calculateTotal(${productIndex})" style="width: 10%;">
    <input type="number" class="form-control" id="tax-${productIndex}" placeholder="Tax %" readonly style="width: 10%;">
    <input type="text" class="form-control total" id="total-${productIndex}" placeholder="Total" readonly style="width: 10%;">
    <button type="button" class="btn btn-danger" onclick="removeProductRow('product-row-${productIndex}', ${productIndex})">Remove</button>
</div>`;
        $('#product-container').append(rowHtml);
        productIndex++;
    }

    window.searchProduct = function(input, index) {
        const name = input.value;
        const suggestionsBox = $(`#suggestions-${index}`);
        if (name.length < 1) {
            suggestionsBox.hide().html('');
            return;
        }
        suggestionsBox.html('').show();
        $.get(productUrl, {
            product_name: name
        }, function(data) {
            if (data.error || data.length === 0) {
                suggestionsBox.html('<div>No product found</div>');
            } else {
                let suggestionHtml = '';
                data.forEach(function(product) {
                    suggestionHtml += `<div onclick="selectProduct(${index}, ${JSON.stringify(product).replace(/"/g, '&quot;')})">${product.product_name}</div>`;
                });
                suggestionsBox.html(suggestionHtml);
            }
        }).fail(() => {
            suggestionsBox.html('<div>Product not found</div>');
        });
    };

    window.selectProduct = function(index, data) {
        const relativePath = data.product_photo ?? '';
        const imageUrl = `/storage/${relativePath}`;

        // Set the product name in the appropriate input field
        $(`#product-name-${index}`).val(data.product_name);

        // Set the other product details
        $(`#photo-${index}`).val(relativePath);
        $(`#price-${index}`).val(data.price);
        $(`#tax-${index}`).val(data.tax ?? 0);
        $(`#qty-${index}`).val(1);

        // Show product image preview
        $(`#img-preview-${index}`).attr('src', imageUrl).show();

        // Hide suggestions box
        $(`#suggestions-${index}`).hide().html('');

        // Recalculate total for this product row
        calculateTotal(index);
    }


    window.calculateTotal = function(index) {
        const price = parseFloat($(`#price-${index}`).val()) || 0;
        const qty = parseFloat($(`#qty-${index}`).val()) || 0;
        const tax = parseFloat($(`#tax-${index}`).val()) || 0;
        const subtotal = price * qty;
        const taxAmount = (subtotal * tax) / 100;
        const total = subtotal + taxAmount;
        $(`#total-${index}`).val(total.toFixed(2));
        calculateGrandTotal();
    }

    window.removeProductRow = function(rowId) {
        $(`#${rowId}`).remove();
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let total = 0;
        $('.total').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        $('#grand-total').text(total.toFixed(2));
    }

    window.submitBill = function() {
        const ownerName = $('#owner_input').val();
        const email = $('#email').val();
        const businessName = $('#business_name').val();
        const phone = $('#phone').val();
        const grandTotal = parseFloat($('#grand-total').text());

        const products = [];
        $('.product-row').each(function(index) {
            const productName = $(this).find('.product-name').val();
            const price = parseFloat($(this).find(`#price-${index}`).val()) || 0;
            const qty = parseInt($(this).find(`#qty-${index}`).val()) || 1;
            const tax = parseFloat($(this).find(`#tax-${index}`).val()) || 0;
            const total = parseFloat($(this).find(`#total-${index}`).val()) || 0;
            const photo = $(this).find(`#photo-${index}`).val();

            products.push({
                product_name: productName,
                price: price,
                qty: qty,
                tax: tax,
                total: total,
                product_photo: photo
            });
        });

        $.ajax({
            url: "{{ route('bills.store') }}",
            type: "POST",
            data: {
                owner_name: ownerName,
                email: email,
                business_name: businessName,
                phone: phone,
                grand_total: grandTotal,
                products: products,
                _token: $('meta[name="csrf-token"]').attr('content'),
            },
            success: function(response) {
                alert('Bill submitted successfully!');
                location.reload();
            },
            error: function(response) {
                alert('Something went wrong, please try again.');
            }
        });
    };
</script>
@endsection