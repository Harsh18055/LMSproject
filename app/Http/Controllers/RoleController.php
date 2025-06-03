<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\EduAdmin;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $modules = ['category', 'user', 'admin', 'role', 'alllead', 'lead', 'confrim', 'complate', 'reject','product'];

        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);

        $rolePermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'role')
            ->first();

        $adminPermissions = Permission::where('role_id', $admin->role_id)->get()->keyBy('module');


        $allRolePermissions = [];
        foreach ($roles as $role) {
            $allRolePermissions[$role->id] = Permission::where('role_id', $role->id)->get()->keyBy('module');
        }

        $roles = Role::withTrashed()->get();

        return view('admin.role.view', compact(
            'roles',
            'modules',
            'rolePermission',
            'adminPermissions',
            'allRolePermissions'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles',
        ]);

        $role = Role::create([
            'name' => $request->name,
        ]);

        if ($request->has('permissions')) {
            foreach ($request->permissions as $module => $perms) {
                Permission::create([
                    'role_id' => $role->id,
                    'module' => $module,
                    'can_view' => isset($perms['can_view']) ? 1 : 0,
                    'can_create' => isset($perms['can_create']) ? 1 : 0,
                    'can_edit' => isset($perms['can_edit']) ? 1 : 0,
                    'can_delete' => isset($perms['can_delete']) ? 1 : 0,
                ]);
            }
        }

        return redirect()->route('admin.role.view')->with('success', 'Role created successfully');
    }






    public function update(Request $request, $roleId)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $roleId,
        ]);

        // Get the role
        $role = Role::findOrFail($roleId);
        $role->name = $request->name;
        $role->save();


        foreach ($request->permissions as $module => $perms) {
            // Find existing permission for this module
            $permission = Permission::where('role_id', $role->id)
                ->where('module', $module)
                ->first();


            if ($permission) {
                $permission->can_view = isset($perms['can_view']) ? 1 : 0;
                $permission->can_create = isset($perms['can_create']) ? 1 : 0;
                $permission->can_edit = isset($perms['can_edit']) ? 1 : 0;
                $permission->can_delete = isset($perms['can_delete']) ? 1 : 0;
                $permission->save();
            } else {
                Permission::create([
                    'role_id' => $role->id,
                    'module' => $module,
                    'can_view' => isset($perms['can_view']) ? 1 : 0,
                    'can_create' => isset($perms['can_create']) ? 1 : 0,
                    'can_edit' => isset($perms['can_edit']) ? 1 : 0,
                    'can_delete' => isset($perms['can_delete']) ? 1 : 0,
                ]);
            }
        }

        return redirect()->route('admin.role.view')->with('success', 'Role updated successfully');
    }


    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function restore($id)
    {
        $Lead = Role::withTrashed()->findOrFail($id);
        $Lead->restore();

        return redirect()->back()->with('success', 'Lead restored successfully!');
    }
    public function restoreAll()
    {
        Role::onlyTrashed()->restore();

        return redirect()->back()->with('success', 'All deleted Lead have been restored!');
    }
    public function restoreSelected(Request $request)
    {
        $ids = $request->input('selected_role', []);

        if (!empty($ids)) {
            Role::onlyTrashed()
                ->whereIn('id', $ids)
                ->restore();
        }

        return redirect()->back()->with('success', 'Selected Lead restored successfully.');
    }
}
