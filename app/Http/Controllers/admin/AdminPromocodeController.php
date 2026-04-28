<?php

namespace App\Http\Controllers\admin;

use App\Models\Promocode;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AdminPromocodeController extends Controller
{
    public function Promocode(){

        
        $promocodes = Promocode::orderByDesc('id')->get();
        
        return view('admin.promocode.promocode',compact('promocodes'));

    }


    public function promocodedelete($id){


        $slider = Promocode::find($id);

        

        if($slider->delete()){

            return redirect()->back()->with('msg',"Promocode deleted.");
        }else{

            return redirect()->back()->with('error',"Promocode did not deleted.");

        }

    }

    public function insertpromocode(Request $request){

        $request->validate([
            'promo_code' => 'required|unique:promocodes,promo_code',
            
        ]);

        $promocode = new Promocode();

        if(!empty($request->promo_code)){

            $promocode->promo_code = $request->promo_code;

        }

        if(!empty($request->message)){


            $promocode->message = $request->message;

        }

        if(!empty($request->start_date)){


            $promocode->start_date = $request->start_date;

        }

        if(!empty($request->end_date)){

            $promocode->end_date = $request->end_date;
        }

        if(!empty($request->no_of_users)){

            $promocode->no_of_users = $request->no_of_users;
        }

        if(!empty($request->minimum_order_amount)){

            $promocode->minimum_order_amount = $request->minimum_order_amount;
        }

        if(!empty($request->discount)){

            $promocode->discount = $request->discount;
        }

        if(!empty($request->discount_type)){

            $promocode->discount_type = $request->discount_type;
        }

        if(!empty($request->max_discount_amount)){

            $promocode->max_discount_amount = $request->max_discount_amount;
        }

        if(!empty($request->repeat_usage)){

            $promocode->repeat_usage = $request->repeat_usage;
        }

        if(!empty($request->no_of_repeat_usage)){

            $promocode->no_of_repeat_usage = $request->no_of_repeat_usage;
        }

        
        if($promocode->save()){

            return redirect()->back()->with('msg','Promocode uploaded.');

        }else{
            return redirect()->back()->with('error','Promocode did not upload.');
        }



    }
}
