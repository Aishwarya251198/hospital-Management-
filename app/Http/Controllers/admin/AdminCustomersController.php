<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomersController extends Controller
{
    

    public function customers(){
         
        $user = User::all();
        return view('admin.customer.customer',compact('user'));

    }

    public function userdelete(Request $request, User $user)
    {
        $id = $request->id;
        $user = User::find($id);
        $user->delete();
        return response()->json(['error'=>false,'message'=>'Deleted successfully']);
    }
}
