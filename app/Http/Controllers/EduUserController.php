<?php

namespace App\Http\Controllers;

use App\Models\EduUser;
use App\Models\EduAdmin;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Mail\UserUpdatedMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Session;


class EduUserController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'username' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/',
                'unique:edu_users,email',
            ],
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&+=!]).{8,}$/',
            ],
        ], [
            'username.required' => 'Please enter your name.',
            'email.required' => 'We need your email address.',
            'email.email' => 'Enter a valid email address(e.g. demo@gmail.com).',
            'email.regex' => 'Only Gmail addresses are allowed (e.g. demo@gmail.com).',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);




        EduUser::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'confirm_password' => Hash::make($request->password_confirmation),
        ]);

        return back()->with('success', 'Registration successful!');
    }



    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ], [
            'username.required' => 'Please enter your username or email.',
            'password.required' => 'Please enter your password.',
        ]);

        $user = EduUser::where('email', $request->username)
            ->orWhere('username', $request->username)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            Session::put('user', $user);


            return redirect()->route('welcome');
        }

        return back()->withErrors(['username' => 'Username or password does not match.'])->withInput();
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login');
    }

    public function showAllUsers()
    {
        $users = EduUser::all();
        $adminId = session('admin_id');
        $admin = EduAdmin::find($adminId);


        $userPermission = Permission::where('role_id', $admin->role_id)
            ->where('module', 'user')
            ->first();

        $users = EduUser::withTrashed()->get();

        return view('admin.user.view', compact('users', 'userPermission'));
    }

    public function destroy($id)
    {
        $user = EduUser::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }


    public function stores(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:edu_users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = new EduUser();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect()->back()->with('success', 'User created successfully!');
    }



    public function update(Request $request, $id)
    {
        $user = EduUser::findOrFail($id);

        $request->validate([
            'username' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:edu_users,email,' . $id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $updatedFields = [];

        if ($request->filled('username') && $request->username !== $user->username) {
            $user->username = $request->username;
            $updatedFields[] = 'Username';
        }

        if ($request->filled('email') && $request->email !== $user->email) {
            $user->email = $request->email;
            $updatedFields[] = 'Email';
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
            $updatedFields[] = 'Password';
        }

        if (!empty($updatedFields)) {
            $user->save();


            Mail::send('admin.emails.user_updated', [
                'username' => $user->username,
                'updatedFields' => $updatedFields
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Your Profile Has Been Updated');
            });

            return redirect()->back()->with('success', 'User updated and email sent successfully!');
        }

        return redirect()->back()->with('info', 'No changes were made.');
    }



    public function restore($id)
    {
        $user = EduUser::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->back()->with('success', 'User restored successfully!');
    }


    public function restoreAll()
    {
        EduUser::onlyTrashed()->restore();

        return redirect()->back()->with('success', 'All deleted users have been restored!');
    }


    public function restoreSelected(Request $request)
    {
        $ids = $request->input('selected_users', []);

        if (!empty($ids)) {
            EduUser::onlyTrashed()
                ->whereIn('id', $ids)
                ->restore();
        }

        return redirect()->back()->with('success', 'Selected users restored successfully.');
    }
}
