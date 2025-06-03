<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\EduAdmin;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EduAdminController extends Controller
{
    public function index()
    {
        $admins = EduAdmin::with('role')->get();
        $roles = Role::all();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);
        $admins = EduAdmin::withTrashed()->get();

        $adminPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'admin')
            ->first();



        return view('admin.addadmin.view', compact('admins', 'roles', 'adminPermission'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:edu_admins,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'name' => 'required|string|max:255',
        ]);

        EduAdmin::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'name' => $request->name,
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('admin.addadmin.view')->with('success', 'Admin added successfully');
    }

    public function profile()
{
    $adminId = session('admin_id');
    $admin = EduAdmin::find($adminId);

    

    return view('admin.profile.view', compact('admin'));
}



    public function updateProfile(Request $request)
    {
        $adminId = session('admin_id');
        $admin = EduAdmin::findOrFail($adminId);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:edu_admins,email,' . $adminId,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;

        if ($request->hasFile('photo')) {
            if ($admin->photo && Storage::exists($admin->photo)) {
                Storage::delete($admin->photo);
            }
            $photoPath = $request->file('photo')->storePublicly('admin_photos', 'public');

            $admin->photo = $photoPath;
        }

        $admin->save();

        return redirect()->route('admin.addadmin.profile')->with('success', 'Profile updated successfully.');
    }


    public function updates(Request $request, $id)
    {


        $request->validate([
            'email' => 'required|email|unique:edu_admins,email,' . $id,
            'password' => 'nullable|min:6',
            'role_id' => 'required|exists:roles,id',
            'name' => 'required|string|max:255',
        ]);

        $admin = EduAdmin::findOrFail($id);
        $admin->email = $request->email;
        $admin->role_id = $request->role_id;
        $admin->name = $request->name;

        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('admin.addadmin.view')->with('success', 'Admin updated successfully');
    }


    public function destroy($id)
    {
        $admin = EduAdmin::findOrFail($id);
        $admin->delete();

        return redirect()->back()->with('success', 'Admin deleted successfully');
    }

    public function updateStatus($id, $status)
    {

        $admin = EduAdmin::findOrFail($id);

        $admin->active = $status;
        $admin->save();

        return redirect()->route('admin.addadmin.view')->with('success', 'Admin status updated successfully');
    }

    public function restore($id)
    {
        $user = EduAdmin::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->back()->with('success', 'Admin restored successfully!');
    }


    public function restoreAll()
    {
        EduAdmin::onlyTrashed()->restore();

        return redirect()->back()->with('success', 'All deleted EduAdmin have been restored!');
    }


    public function restoreSelected(Request $request)
    {
        $ids = $request->input('selected_admin', []);

        if (!empty($ids)) {
            EduAdmin::onlyTrashed()
                ->whereIn('id', $ids)
                ->restore();
        }

        return redirect()->back()->with('success', 'Selected Admin restored successfully.');
    }
}
