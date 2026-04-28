<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use App\Models\Subcategorie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserApiController extends Controller
{
  public function userlogin(Request $request){
   if ($request->email !=null ) {
        // $user=User::where('email',$request->email)->first();
        // $id=User::where('id',$request->id)->first();
        $email=User::where('email',$request->email)->first();
        if ($email) {
            if ( !Hash::check($request->input('password'), $email->password)) {
                return response()->json(['status' => false, 'data' => "Password not matched!"]);
            }
            else{
                return response()->json(['status' => true, 'data' => $email]);

            }


        }
         else {
            return response()->json(['status' => false, 'data' => 'User not found!']);
        }
    } else {
        return response()->json(['status' => false, 'data' => 'Null data pass!']);
    }
    }
    
      public function usercategory(Request $request){
        $category = DB::table('categories')->get();
        if (!empty($category)) {
            return response()->json(['status' => true, 'data' => $category]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
    
    public function usercategoryid(Request $request){
        $category = Subcategorie::where('category_id',$request->category_id)->OrderByDesc('id')->get();
        if (!empty($category)) {
            return response()->json(['status' => true, 'data' => $category]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
    
     public function userservice(Request $request){
        $service = DB::table('services')->get();
        if (!empty($service)) {
            return response()->json(['status' => true, 'data' => $service]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
    
    public function userbanner(Request $request){
        $banner = DB::table('banners')->get();
        if (!empty($banner)) {
            return response()->json(['status' => true, 'data' => $banner]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
 }
