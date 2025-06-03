<?php

namespace App\Http\Controllers;

use Log;
use App\Models\Bill;
use App\Models\Product;

use App\Models\EduAdmin;

use App\Models\Permission;

use App\Models\BillProduct;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);


        $productPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'product')
            ->first();

        return view('admin.product.view', compact('products', 'productPermission'));
    }

    public function mange()
    {
        $products = Product::all();  // Retrieve all products
        return view('admin.product.productgirdview', compact('products'));  // Pass products to the view
    }


    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'qty' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
        ]);

        $product_photo = null;
        if ($request->hasFile('product_photo')) {
            $product_photo = $request->file('product_photo')->store('product_photos', 'public');
        }

        Product::create([
            'product_name' => $request->product_name,
            'product_photo' => $product_photo,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'qty' => $request->qty,
            'tax' => $request->tax,
        ]);

        return redirect()->back()->with('success', 'Product created successfully!');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'qty' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
        ]);

        $updateData = [
            'product_name' => $request->product_name,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'qty' => $request->qty,
            'tax' => $request->tax,
        ];

        if ($request->hasFile('product_photo')) {

            if ($product->product_photo) {
                Storage::delete('public/' . $product->product_photo);
            }

            $product_photo = $request->file('product_photo')->store('product_photos', 'public');
            $updateData['product_photo'] = $product_photo;
        }

        $product->update($updateData);

        return redirect()->back()->with('success', 'Product updated successfully!');
    }


    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully!');
    }


    public function getProductByName(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string',
        ]);

        // Try to fetch the products based on the product_name
        $products = Product::where('product_name', 'like', '%' . $request->product_name . '%')->get();

        if ($products->isEmpty()) {
            return response()->json(['error' => 'No products found'], 404);
        }

        return response()->json($products);
    }

    public function storebil(Request $request)
    {
        // Store the Bill
        $bill = Bill::create([
            'owner_name' => $request->owner_name,
            'email' => $request->email,
            'business_name' => $request->business_name,
            'phone' => $request->phone,
            'grand_total' => $request->grand_total,
        ]);

        // Store the Bill Products
        foreach ($request->products as $product) {
            $bill->billProducts()->create([
                'product_name' => $product['product_name'],
                'price' => $product['price'],
                'qty' => $product['qty'],
                'tax' => $product['tax'],
                'total' => $product['total'],
                'product_photo' => $product['product_photo'] ?? null,
            ]);
        }

        return response()->json(['message' => 'Bill and products stored successfully']);
    }
    public function view()
    {

        $products = BillProduct::all();
        $bills = Bill::with('billProducts')->get();

        return view('admin.bil.bilproof', compact('products', 'bills'));
    }

    public function generatePdf($billId)
    {

        $bill = Bill::with('billProducts')->findOrFail($billId);


        $pdf = PDF::loadView('pdf.product_summary', compact('bill'));


        return $pdf->download('bill-' . $bill->id . '.pdf');
    }
}
