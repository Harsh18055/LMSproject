<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Lead;
use App\Models\Role;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\EduAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
     public function index()
    {
        // Basic counts
        $adminCount = EduAdmin::count();
        $userCount = User::count();
        $categoryCount = Category::count();
        $roleCount = Role::count();
        $productCount = Product::count();
        $billCount = Bill::count();
        $allLeads = Lead::count();
        $confirmedLeads = Lead::where('status', 'confirm')->count();
        $rejectedLeads = Lead::where('status', 'reject')->count();
        $completeLeads = Lead::where('status', 'complete')->count();
        $lead = Lead::where('status', 'lead')->count();

       
        $productData = DB::table('products')->select('product_name', 'qty', 'price')->get();
        $productNames = $productData->pluck('product_name');
        $productQuantities = $productData->pluck('qty');
        $productPrices = $productData->pluck('price');

      
        return view('admin.dashboard', compact(
            'adminCount',
            'userCount',
            'categoryCount',
            'roleCount',
            'productCount',
            'billCount',
            'allLeads',
            'confirmedLeads',
            'rejectedLeads',
            'completeLeads',
            'lead',
            'productNames',
            'productQuantities',
            'productPrices'
        ));
    }
}
