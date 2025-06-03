<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Lead;
use Illuminate\Http\Request;

class BilController extends Controller
{
    public function getLeadDetails(Request $request)
    {
        $request->validate([
            'owner_name' => 'required|string',
        ]);

        // Try to fetch the lead based on owner_name
        $lead = Lead::where('owner_name', $request->owner_name)
            ->where('status', 'confirm') // Only confirmed leads
            ->first();

        if ($lead) {
            return response()->json([
                'email' => $lead->email,
                'business_name' => $lead->business_name,
                'owner_name' => $lead->owner_name,
                'phone' => $lead->phone,
            ]);
        } else {
            return response()->json(['error' => 'Lead not found'], 404);
        }
    }


    public function index()
    {
        $leads = Lead::where('status', 'confirm')->get();
        return view('admin.bil.view', compact('leads'));
    }
    public function destroy($id)
    {
        $bill = Bill::findOrFail($id);

        $bill->billProducts()->delete();

    
        $bill->delete();

        return redirect()->back()->with('success', 'Bill deleted successfully.');
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'owner_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
    ]);

    $bill = Bill::findOrFail($id);

    
    $oldOwnerName = $bill->owner_name;
    $oldPhone = $bill->phone;

   
    $bill->owner_name = $request->owner_name;
    $bill->phone = $request->phone;
    $bill->save();

    
    $lead = Lead::where('owner_name', $oldOwnerName)
                            ->where('phone', $oldPhone)
                            ->where('status', 'confirm')
                            ->first();

    if ($lead) {
        $lead->owner_name = $request->owner_name;
        $lead->phone = $request->phone;
        $lead->save();
    }

    return redirect()->back()->with('success', 'Bill and related lead updated successfully.');
}


}
