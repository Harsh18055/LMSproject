<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenance
{


    public function handle($request, Closure $next)
    {
        if (
            session('edu_admin_id') ||
            $request->is('admin*') ||
            $request->is('leads*') ||
            $request->is('category*') ||
            $request->is('products*') ||
            $request->is('bil*') ||
            $request->is('bilproof*') ||
            $request->is('generate-pdf*') ||
            $request->is('form*') ||
            $request->is('maintenance*') ||
            $request->is('dashboard*')
        ) {
            return $next($request);
        }


      
        $setting = DB::table('maintenance_settings')->first();

        if ($setting && $setting->start_time && $setting->end_time) {
            $now = Carbon::now('Asia/Kolkata');
            $start = Carbon::parse($setting->start_time, 'Asia/Kolkata');
            $end = Carbon::parse($setting->end_time, 'Asia/Kolkata');

            if ($now->between($start, $end)) {
                return response()->view('website.maintenance', [
                    'end_time' => $end->toDateTimeString()
                ]);
            }
        }

        return $next($request);
    }
}
