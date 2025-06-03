<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Log::info('AdminAuth middleware triggered');
        // Log::info($request->session()->all()); 
    
        if (!$request->session()->has('is_admin_logged_in')) {
            return redirect()->route('admin')->withErrors(['access' => 'You must be logged in']);
        }
    
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');
        return $response;
    }
    
}
