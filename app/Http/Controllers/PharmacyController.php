<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Pharmacy;
use Illuminate\Support\Facades\DB;




class PharmacyController extends Controller
{
    //

    public function pharmacyinvoice($id){
        $data = DB::table('pharmacies')
        ->where("pharmacies.id",$id)
        ->select('pharmacies.*')
        ->get();
        $pharmacy = $data->toArray();
       

        return view('pharmacy.print', ['pharmacy' => $pharmacy]);

    }
    public function index(){
        $title='Pharmacy';
        $docs=User::where(function ($query) {
            $query->where('user_type', '=', 'doctor')
                  ->orWhere('user_type', '=', 'admin');
        })->get();
        $doc=DB::table('medcats')->get();
        $data=DB::table('pharmacies')->get();
        return view('pharmacy.index',compact("title","docs","data","doc"));
    }

    public function createPharmacy(Request $request){
        $Pharmacy=new Pharmacy();
        $Pharmacy->medicinename=$request->medicinename;
        $Pharmacy->medicinecategory=$request->medicinecategory;
        $Pharmacy->price=$request->price;
        $Pharmacy->tax=$request->tax;
        $Pharmacy->stock=$request->stock;

        try {
            $Pharmacy->save();
            return redirect()->back()->with('success',"New Pharmacy Added Success.");
        } catch (\Throwable $th) {
            return redirect()->back()->with('fail',"Error Occured!");
        }
    }


}
