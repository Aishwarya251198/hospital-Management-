<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Pathology;
use Illuminate\Support\Facades\DB;




class PathologyController extends Controller
{
    //

    public function pathologyinvoice($id){
        $data = DB::table('pathologies')
        ->where("pathologies.id",$id)
        ->select('pathologies.*')
        ->get();
        $pathology = $data->toArray();
        return view('pathology.print', ['pathology' => $pathology]);

    }
    public function index(){
        $title='Pathology';
        $docs=User::where(function ($query) {
            $query->where('user_type', '=', 'doctor')
                  ->orWhere('user_type', '=', 'admin');
        })->get();
        $doc=DB::table('categories')->get();
        $data=DB::table('pathologies')->get();
        return view('pathology.index',compact("title","docs","data","doc"));
    }

    public function createPathology(Request $request){
        $Pathology=new Pathology();
        $Pathology->testname=$request->testname;
        $Pathology->testcategory=$request->testcategory;
        $Pathology->price=$request->price;
        $Pathology->tax=$request->tax;
        $Pathology->reportdays=$request->reportdays;

        try {
            $Pathology->save();
            return redirect()->back()->with('success',"New Pathology Added Success.");
        } catch (\Throwable $th) {
            return redirect()->back()->with('fail',"Error Occured!");
        }
    }


}
