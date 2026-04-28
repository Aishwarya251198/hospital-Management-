<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use App\Models\Membership;
use Illuminate\Http\Request;

class AdminMembershipController extends Controller
{
    public function membership(){
       $memberships = Membership::all();
        return view('admin.membership.membership',compact('memberships'));
    }
    public function addmembership ()
    {
     return view('admin.membership.admin_addmembership');
    }
    public function insertmembership (Request $request)

    {

        $membership = new Membership;
        $membership->type = $request->type;
        $membership->amount = $request->amount;
        $membership->duration = $request->duration;

        $membership->save();



        return redirect('admin/membership');

    }





    public function editmembership (Request $request,Membership $Membership)

    {

        $id = $request->id;
        $membership  = Membership::findOrFail($id);
        return view('admin.membership.admin_editmembership',compact('membership'));

    }





    public function updatemembership(Request $request, Membership $membership)

    {

        $id = $request->id;

        $data = array(
            'type'=>$request->type,
            'amount'=>$request->amount,
            'duration'=>$request->duration,

        );
        $membership = Membership::findOrFail($id);

        $membership->update($data);

        return redirect('admin/membership');



    }





    public function deletemembership(Request $request, $id)

    {

        $model = Membership::find($id);

        $model->delete();



        return redirect()->back()->with('msg', 'Membership Deleted');

    }

}
