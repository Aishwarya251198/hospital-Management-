<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Newoffer;
use App\Models\Subcategorie;
use Illuminate\Http\Request;

class AdminNewofferController extends Controller
{
    public function newoffer(){

        
      $sliders = Newoffer::orderByDesc('id')->get();
        $categories = Categorie::where('status',1)->get();
        $subcategories = Subcategorie::where('status',1)->get();
        return view('admin.newoffer.newoffer',compact('sliders','categories','subcategories'));

    }


    public function newofferdelete($id){


        $slider = Newoffer::find($id);

        if (!empty($slider->image)) {
            $path1 = public_path('uploads/offer/' . $slider->image);
            if (file_exists($path1)) {
                unlink($path1);
            }
        }

        if($slider->delete()){

            return redirect()->back()->with('msg',"New offer image deleted.");
        }else{

            return redirect()->back()->with('error',"New offer image not deleted.");

        }

    }

    public function insertnewoffer(Request $request){

        $request->validate(['image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048']);

        $slider = new Newoffer();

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
            $image->move('uploads/offer/', $image_name);
            $slider->image = $image_name;
        }


        if($slider->save()){

            return redirect()->back()->with('msg','Offer slider uploaded.');

        }else{
            return redirect()->back()->with('error','Offer slider did not upload.');
        }



    }
}
