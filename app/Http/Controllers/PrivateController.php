<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Privateroom;
use Illuminate\Support\Facades\DB;




class PrivateController extends Controller
{
    //
    public function index(){
        $title='Private Ward Room';
        $docs=User::where(function ($query) {
            $query->where('user_type', '=', 'doctor')
                  ->orWhere('user_type', '=', 'admin');
        })->get();
        $data=DB::table('privaterooms')->get();
        return view('private.index',compact("title","docs","data"));
    }

    public function createprivate(Request $request){
        $private=new Privateroom();
        $private->roomnumber=$request->roomnumber;
        $private->price=$request->price;
        try {
            $private->save();
            return redirect()->back()->with('success',"New Private Added Success.");
        } catch (\Throwable $th) {
            return redirect()->back()->with('fail',"Error Occured!");
        }
    }


}
