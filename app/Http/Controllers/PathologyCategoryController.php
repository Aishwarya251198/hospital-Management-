<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Category;
use Illuminate\Support\Facades\DB;


class PathologyCategoryController extends Controller
{
    //
    public function index(){
        $title='Pathology Category';
        $docs=User::where(function ($query) {
            $query->where('user_type', '=', 'doctor')
                  ->orWhere('user_type', '=', 'admin');
        })->get();
        $data=DB::table('categories')->get();
        return view('pathologycategory.index',compact("title","docs","data"));
    }

    public function createCategory(Request $request){
        $category=new Category();
        $category->categoryname=$request->categoryname;

        try {
            $category->save();
            return redirect()->back()->with('success',"New Category Added Success.");
        } catch (\Throwable $th) {
            return redirect()->back()->with('fail',"Error Occured!");
        }
    }

}
