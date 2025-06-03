<?php

namespace App\Http\Controllers;


use App\Models\Page;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
    {
        return view('admin.page.view');
    }

    public function store(Request $request)
    {

        if ($request->has('section_name')) {
            Page::create([
                'name' => $request->section_name
            ]);
        }


        if ($request->has('category_name')) {
            foreach ($request->category_name as $index => $name) {
                $imagePath = null;
                if (isset($request->category_image[$index])) {
                    $imagePath = $request->category_image[$index]->store('categories', 'public');
                }

                Category::create([
                    'name' => $name,
                    'image' => $imagePath,
                ]);
            }
        }


        if ($request->has('product_name')) {
            foreach ($request->product_name as $index => $name) {
                $photoPath = null;
                if (isset($request->product_photo[$index])) {
                    $photoPath = $request->product_photo[$index]->store('products', 'public');
                }

                Product::create([
                    'product_name' => $name,
                    'product_photo' => $photoPath,
                    'price' => $request->price[$index],
                    'sale_price' => $request->sale_price[$index],
                    'description' => $request->description[$index],
                    'qty' => $request->qty[$index],
                    'tax' => $request->tax[$index],
                ]);
            }
        }

        return back()->with('success', 'Data saved successfully.');
    }
}
