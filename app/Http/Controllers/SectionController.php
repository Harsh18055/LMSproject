<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SectionController extends Controller
{
    public function index()
    {
           $pages = Page::all(); 
        $layout = DB::table('page_layouts')->where('page', 'home')->value('layout_json');
        $sections = json_decode($layout, true) ?? [];

        return view('admin.sections.index', compact('sections','pages'));
    }

    public function save(Request $request)
    {
        DB::table('page_layouts')->updateOrInsert(
            ['page' => 'home'],
            ['layout_json' => json_encode($request->sections)]
        );

        return redirect()->back()->with('success', 'Layout saved successfully.');
    }
public function update(Request $request, $pageId)
{
    $request->validate([
        'sections' => 'required|array'
    ]);

    $page = \App\Models\Page::find($pageId)?->slug ?? 'home'; 

    DB::table('page_layouts')->updateOrInsert(
        ['page' => $page],
        ['layout_json' => json_encode($request->sections)]
    );

    return redirect()->back()->with('success', 'Layout updated successfully.');
}


}
