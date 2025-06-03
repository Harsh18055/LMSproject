<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
      public function index()
    {
        $setting = DB::table('maintenance_settings')->first();
        return view('admin.maintenance.view', compact('setting'));
    }

   
    public function update(Request $request)
    {
        $request->validate([
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
        ]);

        DB::table('maintenance_settings')->update([
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.maintenance')->with('success', 'Maintenance time updated successfully.');
    }
    

}
