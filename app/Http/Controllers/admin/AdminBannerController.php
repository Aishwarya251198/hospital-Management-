<?php



namespace App\Http\Controllers\admin;



use App\Models\Categorie;

use App\Models\Banner;

use App\Http\Controllers\Controller;

use App\Models\Subcategorie;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;



class AdminBannerController extends Controller

{

    //



    public function banner(){



        $banner = Banner::orderByDesc('id')->get();

       

        return view('admin.banner.banner',compact('banner'));



    }





    public function bannerdelete($id){





        $banner = Banner::find($id);



        if (!empty($banner->image)) {

            $path1 = public_path('uploads/banners/' . $banner->image);

            if (file_exists($path1)) {

                unlink($path1);

            }

        }



        if($banner->delete()){



            return redirect()->back()->with('msg',"Banner item deleted.");

        }else{



            return redirect()->back()->with('error',"Banner item did not deleted.");



        }



    }



    public function insertbanner(Request $request){



        $request->validate(['image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048']);



        $banner = new banner();


        if(!empty($request->title)){
            $banner->title = $request->title;
        }

        if ($request->hasfile('image')) {



            $image = $request->file('image');

            $ext = $image->getClientOriginalExtension();

            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;

            $image->move('uploads/banners/', $image_name);

            $banner->image = $image_name;

        }
        if($banner->save()){

            return redirect()->back()->with('msg','Image banner uploaded.');

        }else{

            return redirect()->back()->with('error','Image banner did not upload.');

        }

    }

}

