<?php



namespace App\Http\Controllers\admin;



use App\Models\Categorie;

use App\Models\Flashsale;

use App\Http\Controllers\Controller;

use App\Models\Subcategorie;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;



class AdminFlashsaleController extends Controller

{

    //



    public function flashsale(){



        $flashsale = Flashsale::orderByDesc('id')->get();



        return view('admin.flashsale.flashsale',compact('flashsale'));



    }





    public function flashsaledelete($id){

        $flashsale = Flashsale::find($id);

        if($flashsale->delete()){



            return redirect()->back()->with('msg',"Flashsale item deleted.");

        }else{



            return redirect()->back()->with('error',"Flashsale item did not deleted.");



        }



    }



    public function insertflashsale(Request $request){



        $flashsale = new Flashsale();


        if(!empty($request->title)){
            $flashsale->title = $request->title;
        }
        if($flashsale->save()){

            return redirect()->back()->with('msg','Image Flashsale uploaded.');

        }else{

            return redirect()->back()->with('error','Image Flashsale did not upload.');

        }

    }

}

