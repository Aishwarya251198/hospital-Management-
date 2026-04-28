<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use App\Models\Productsvariant;
use App\Models\Order;
use App\Models\Admin;
use App\Models\User;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class AdminDashboardController extends Controller

{
    //
    public function admindashboard()
    {
        // $products = Productsvariant::all();
        // $order = Order::all();
        $user = DB::table('users');
        $datacount= $user->select('users.*')->count();
        $category = DB::table('categories');
        $categorycount= $user->select('category.*')->count();
        $subcategory = DB::table('subcategories');
        $subcategorycount= $user->select('subcategory.*')->count();
        // $lowstock = DB::table('productsvariants')->where('stock', '<', 5)->get();
        // $outofstock = DB::table('productsvariants')->where('stock', '<', 1)->get();
        return view('admin.admin_dashboard',['datacount' => $datacount,'categorycount' => $categorycount,'subcategorycount' => $subcategorycount]);

    }

    public function dashboard()
    {
        $products = DB::table('products');
        $productscount= $products->select('products.*')->count();
        $services = DB::table('services');
        $servicescount= $services->select('services.*')->count();
        $complaints = DB::table('complaints');
        $complaintscount= $complaints->select('complaints.*')->count();
        $enquiries = DB::table('enquiries');
        $enquiriescount= $enquiries->select('enquiries.*')->count();
        $techcount=User::where('designation_id',5)->count();
        $pendingcomplaint=Complaint::where('status','Pending')->count();
        $cancelcomplaint=Complaint::where('status','Cancel')->count();
        $completecomplaint=Complaint::where('status','Complete')->count();
        return view('crm.crm_dashboard',['productscount' => $productscount,'servicescount' => $servicescount,
        'complaintscount' => $complaintscount,'techcount' => $techcount,'pendingcomplaint' => $pendingcomplaint,'completecomplaint' => $completecomplaint,
        'cancelcomplaint' => $cancelcomplaint]);

    }

}

