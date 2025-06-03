<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
     public function index()
    {
        $slider = Slider::first(); // Only one image
        return view('admin.slider.index', compact('slider'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $slider = Slider::first() ?? new Slider();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/slider'), $imageName);
            $slider->image = 'uploads/slider/' . $imageName;
        }

        $slider->save();

        return redirect()->back()->with('success', 'Slider updated.');
    }
}
