<?php

namespace App\Http\Controllers;

use App\Models\EduAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class AdminLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        $admin = EduAdmin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            if ($admin->active) {

                $request->session()->put('admin_id', $admin->id);
                $request->session()->put('is_admin_logged_in', true);
                $request->session()->put('admin_email', $admin->email);
                

                return redirect()->route('dashboard');
            } else {
                return back()->withErrors(['email' => 'Your account is deactivated'])->withInput();
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }
    public function logout(Request $request)
    {
        // Log::info('Inside logout before flush:', $request->session()->all());

        $request->session()->flush();

        // Log::info('After flush:', $request->session()->all());

        return redirect()->route('admin')->with('success', 'Logged out successfully');
    }
}
