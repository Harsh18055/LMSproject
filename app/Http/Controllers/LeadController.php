<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\EduAdmin;
use App\Models\Permission;
use Illuminate\Http\Request;

class LeadController extends Controller
{

    public function index()
    {
        $leads = Lead::all();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);


        $leadPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'alllead')
            ->first();

        $leads = Lead::withTrashed()->get();

        return view('admin.lead.view', compact('leads', 'leadPermission'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:leads,email',
            'business_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'status' => 'required|in:lead,confirm,complete,reject',
        ]);

        Lead::create([
            'email' => $request->email,
            'business_name' => $request->business_name,
            'owner_name' => $request->owner_name,
            'phone' => $request->phone,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Lead created successfully!');
    }




    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $request->validate([
            'email' => 'required|email|unique:leads,email,' . $id,
            'business_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',

        ]);

        $lead->update([
            'email' => $request->email,
            'business_name' => $request->business_name,
            'owner_name' => $request->owner_name,
            'phone' => $request->phone,

        ]);

        return redirect()->back()->with('success', 'Category updated successfully!');
    }



    public function destroy($id)
    {
        $lead = Lead::findOrFail($id);
        $lead->delete();

        return redirect()->back()->with('success', 'Lead deleted successfully!');
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:lead,confirm,complete,reject',
        ]);

        $lead = Lead::findOrFail($id);
        $lead->status = $request->status;
        $lead->save();

        return redirect()->back()->with('success', 'Lead status updated successfully!');
    }

    public function showConfirmLeads()
    {
        $leads = Lead::where('status', 'confirm')->get();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);


        $leadPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'confrim')
            ->first();

        $leads = Lead::withTrashed()->where('status', 'confirm')->get();
        return view('admin.lead.confirm', compact('leads', 'leadPermission'));
    }

    public function showCompleteLeads()
    {
        $leads = Lead::where('status', 'complete')->get();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);


        $leadPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'complate')
            ->first();

        $leads = Lead::withTrashed()->where('status', 'complete')->get();
        return view('admin.lead.complete', compact('leads', 'leadPermission'));
    }

    public function showRejectLeads()
    {
        $leads = Lead::where('status', 'reject')->get();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);


        $leadPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'reject')
            ->first();

        $leads = Lead::withTrashed()->where('status', 'reject')->get();
        return view('admin.lead.reject', compact('leads', 'leadPermission'));
    }

    public function showLeads()
    {
        $leads = Lead::where('status', 'lead')->get();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);


        $leadPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'lead')
            ->first();

        $leads = Lead::withTrashed()->where('status', 'lead')->get();

        return view('admin.lead.lead', compact('leads', 'leadPermission'));
    }


    public function restore($id)
    {
        $Lead = Lead::withTrashed()->findOrFail($id);
        $Lead->restore();

        return redirect()->back()->with('success', 'Lead restored successfully!');
    }
    public function restoreAll()
    {
        Lead::onlyTrashed()->restore();

        return redirect()->back()->with('success', 'All deleted Lead have been restored!');
    }
    public function restoreSelected(Request $request)
    {
        $ids = $request->input('selected_lead', []);

        if (!empty($ids)) {
            Lead::onlyTrashed()
                ->whereIn('id', $ids)
                ->restore();
        }

        return redirect()->back()->with('success', 'Selected Lead restored successfully.');
    }
}
