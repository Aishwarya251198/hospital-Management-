<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Feature;
use App\Models\Product;
use App\Models\Subcategorie;
use Illuminate\Http\Request;

class AdminFeaturedController extends Controller
{
    public function featured(){

       
        

       $products = Product::where('status',1)->get();

        $sliders = Feature::orderByDesc('id')->get();

        return view('admin.featured.featured',compact('sliders','products'));

    }


    public function featuredelete($id){


        $slider = Feature::find($id);

        if (!empty($slider->banner_image)) {
            $path1 = public_path('uploads/featured/' . $slider->banner_image);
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

    public function insertfeature(Request $request){

        //$request->validate(['banner_image'=>'required|banner_image|mimes:jpeg,png,jpg,gif,svg|max:2048']);
       
        $slider = new Feature();
         
        $slider->stage = $request->stage;
       $productdata = $request->product_id;
       if(!empty($productdata)) { 
            $productdata = (implode(',',$productdata)) ; 
        $slider->product_id = $productdata;
        
        }

        $slider->title = $request->title;
       $slider->description = $request->description;

        if ($request->hasfile('banner_image')) {

            $banner_image = $request->file('banner_image');
            $ext = $banner_image->getClientOriginalExtension();
            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;
            $banner_image->move('uploads/featured/', $image_name);
            $slider->banner_image = $image_name;
        }


        if($slider->save()){

            return redirect()->back()->with('msg','Image slider uploaded.');

        }else{
            return redirect()->back()->with('error','Image slider did not upload.');
        }



    }
}
