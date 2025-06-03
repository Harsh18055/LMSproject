<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

use Jenssegers\Agent\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class WebsiteController extends Controller
{
public function welcome()
{
    $layoutJson = DB::table('page_layouts')->value('layout_json');
    $pageLayouts = json_decode($layoutJson, true);

    $categories = Category::limit(6)->get();
    $products = Product::limit(6)->get();
   
    return view('website.welcome', compact('pageLayouts', 'categories', 'products'));
}


public function detectInfo()
{
    $agent = new Agent();

    $os = $agent->platform();
    $osVersion = $agent->version($os);
    if ($os === 'Windows' && $osVersion === '10.0') {
        $osVersion = '11';
    }

    $browser = $agent->browser();
    $browserVersion = $agent->version($browser);
    $deviceType = $agent->isDesktop() ? 'Desktop' : ($agent->isMobile() ? 'Mobile' : 'Tablet');

    // Get IP (handle localhost)
    $ip = request()->ip();
    if ($ip === '127.0.0.1' || $ip === '::1') {
        // fallback to public IP (for local testing)
        $ip = Http::get('https://api.ipify.org')->body();
    }

    // Fetch IP info using ipinfo.io
    $token = '4d72a20e02534b'; // Replace with your token
    $response = Http::get("https://ipinfo.io/{$ip}/json?token={$token}");
    $data = $response->json();

    $city = $data['city'] ?? 'Unknown';
    $region = $data['region'] ?? 'Unknown';
    $country = $data['country'] ?? 'Unknown';
    $org = $data['org'] ?? 'Unknown';
    $loc = explode(',', $data['loc'] ?? '0,0');
    $latitude = $loc[0];
    $longitude = $loc[1];

    return view('website.demo', compact(
        'os', 'osVersion', 'browser', 'browserVersion', 'deviceType',
        'ip', 'city', 'region', 'country', 'latitude', 'longitude', 'org'
    ));
}
}



