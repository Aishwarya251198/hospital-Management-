<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Delivery;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Orderdetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class AdminOrderController extends Controller
{
    //
    
    
    
    public function orders(){

        $orders = Order::OrderByDesc('id')->get();
           
        $orderdetails = Orderdetail::get();
        $payments = Payment::get();
        $users = User::all();
 
        return view('admin.orders.admin_orders',compact('orders','orderdetails','payments','users'));
    }

    public function orderdetails($id)
    {
        $orderdetails = Orderdetail::where('order_id',$id)->get();
        $brands = Brand::all();
        $data = DB::table('productsvariants')
        ->join('units','units.id','=','productsvariants.measurement_unit_id')
        ->select('productsvariants.*','units.name as uname')
        ->get();
        $users = User::all();
        $orders = Order::where('id',$id)->OrderByDesc('id')->first();
        $products = Product::all();
        $payments = Payment::where('orderid',$id)->get();
        $deliverys = Delivery::where('status','1')->get();
        
        return view('admin.orders.adminorderdetails',compact('orderdetails','payments','products','data','brands','orders','users', 'deliverys'));
    }


    public function orderinvoice($id)
    {
        
        $orderdetails = Orderdetail::where('order_id',$id)->get();
        $brands = Brand::all();
        $data = DB::table('productsvariants')
        ->join('units','units.id','=','productsvariants.measurement_unit_id')
        ->select('productsvariants.*','units.name as uname')
        ->get();
        $users = User::all();
        $orders = Order::where('id',$id)->OrderByDesc('id')->first();
        $products = Product::all();
        $payments = Payment::where('orderid',$id)->get();

        return view('admin.orders.adminorderinvoice',compact('orderdetails','payments','products','data','brands','orders','users'));
    }


}
