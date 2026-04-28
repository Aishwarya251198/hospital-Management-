<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Medcat;
use Illuminate\Support\Facades\DB;




class MedicineCategoryController extends Controller
{
    //
    public function index(){
        $title='Medicine Category';
        $docs=User::where(function ($query) {
            $query->where('user_type', '=', 'doctor')
                  ->orWhere('user_type', '=', 'admin');
        })->get();
        $data=DB::table('medcats')->get();
        return view('medcat.index',compact("title","docs","data"));
    }

    public function createMedcat(Request $request){
        $Medcat=new Medcat();
        $Medcat->medcat=$request->medcat;

        try {
            $Medcat->save();
            return redirect()->back()->with('success',"New Medicine Category Added Success.");
        } catch (\Throwable $th) {
            return redirect()->back()->with('fail',"Error Occured!");
        }
    }


}
