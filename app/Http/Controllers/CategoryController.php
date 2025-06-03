<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EduAdmin;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{

    public function index()
    {

        $adminId = session('admin_id');

        if (!$adminId) {
            Log::warning('Admin session not found. Redirecting to login.');
            return redirect()->route('admin')->withErrors(['login' => 'Session expired. Please login again.']);
        }



        $admin = EduAdmin::find($adminId);

        if (!$admin) {
            Log::error("Admin with ID {$adminId} not found in the database.");
            return redirect()->route('admin')->withErrors(['login' => 'Admin not found.']);
        }


        $categoryPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'category')
            ->first();




        $categories = Category::all();

        $categories = Category::withTrashed()->get();
        


        return view('admin.category.view', compact('categories', 'categoryPermission'));
    }







    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            
        ]);

          $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
    }

        Category::create([
            'name' => $request->name,
             'image' => $imagePath,
        ]);

        return redirect()->route('categories.view')->with('success', 'Category added!');
    }




    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
               'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

       


        $category = Category::findOrFail($id);
          if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
        $category->image = $imagePath;
    }
        $category->name = $request->name;
          $category->is_draft = false;
        $category->save();

        return redirect()->back()->with('success', 'Category updated successfully!');
    }



    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function restore($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->back()->with('success', 'Category restored successfully!');
    }
    public function restoreAll()
    {
        Category::onlyTrashed()->restore();

        return redirect()->back()->with('success', 'All deleted categories have been restored!');
    }
    public function restoreSelected(Request $request)
    {
        $ids = $request->input('selected_categories', []);

        if (!empty($ids)) {
            Category::onlyTrashed()
                ->whereIn('id', $ids)
                ->restore();
        }

        return redirect()->back()->with('success', 'Selected categories restored successfully.');
    }
public function autosave(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    // Optional: add admin_id if your categories are user-specific
    $category = Category::firstOrCreate(
        ['name' => $request->name, 'is_draft' => true]
    );

    return response()->json(['success' => true, 'category_id' => $category->id]);
}

public function forceDelete($id)
{
    $category = Category::withTrashed()->findOrFail($id);
    $category->forceDelete();

    return redirect()->back()->with('success', 'Category permanently deleted.');
}

public function data()
{
    $categories = Category::limit(6)->get(); 
    return view('website.welcome', compact('categories'));
}
    
}
