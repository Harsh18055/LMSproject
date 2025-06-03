<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bill Details - {{ $bill->id }}</title>
</head>

<body>
    <h1>Bill ID: {{ $bill->id }}</h1>
    <h3>Owner Name: {{ $bill->owner_name }}</h3>
    <h4>Phone: {{ $bill->phone }}</h4>
    <table border="1">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Product Image</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Tax</th>
                <th>Total</th>

            </tr>
        </thead>
        <tbody>
            @foreach($bill->billProducts as $product)
            <tr>
                <td>{{ $product->product_name }}</td>
                <td>
                    @if ($product['product_photo'])
                    <img src="{{ public_path('storage/' . $product['product_photo']) }}" width="100" height="100" />
                    @else
                    No Image
                    @endif
                </td>
                <td>{{ number_format($product->price, 2) }}</td>
                <td>{{ $product->qty }}</td>
                <td>{{ number_format($product->tax, 2) }}</td>
                <td>{{ number_format($product->total, 2) }}</td>

            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>