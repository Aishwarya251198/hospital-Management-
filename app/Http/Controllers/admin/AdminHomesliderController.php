<?php

namespace App\Http\Controllers\admin;

use App\Models\Categorie;
use App\Models\Homeslider;
use App\Http\Controllers\Controller;
use App\Models\Subcategorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminHomesliderController extends Controller
{
    //

    public function homeslider(){

        // $data = DB::table('homesliders')
        // ->join('subcategories', 'subcategories.id','=','homesliders.sub_category_id')
        // ->join('categories', 'categories.id','=','homesliders.category_id')
        // ->select('homesliders.*','categories.name as cname','subcategories.subcategory as sname')
        // ->get();

       


        $sliders = Homeslider::orderByDesc('id')->get();
        $categories = Categorie::where('status',1)->get();
        $subcategories = Subcategorie::where('status',1)->get();
        return view('admin.homeslider.hoomeslider',compact('sliders','categories','subcategories'));

    }


    public function homesliderdelete($id){


        $slider = Homeslider::find($id);

        if (!empty($slider->image)) {
            $path1 = public_path('uploads/homesliders/' . $slider->image);
            if (file_exists($path1)) {
                unlink($path1);
            }
        }

        if($slider->delete()){

            return redirect()->back()->with('msg',"Home slider item deleted.");
        }else{

            return redirect()->back()->with('error',"Home slider item did not deleted.");

        }

    }

    public function inserthomeslider(Request $request){

        $request->validate(['image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048']);

        $slider = new Homeslider();

        if(!empty($request->category)){

            $slider->category_id = $request->category;

        }

        if(!empty($request->subcategory)){


            $slider->sub_category_id = $request->subcategory;

        }

        if(!empty($request->title)){


            $slider->title = $request->title;

        }

        if(!empty($request->description)){

            $slider->description = $request->description;


        }


        if ($request->hasfile('image')) {

            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;
            $image->move('uploads/homesliders/', $image_name);
            $slider->image = $image_name;
        }


        if($slider->save()){

            return redirect()->back()->with('msg','Image slider uploaded.');

        }else{
            return redirect()->back()->with('error','Image slider did not upload.');
        }



    }

}
