<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\Http\Request;

class AdminShippingController extends Controller
{
    public function shipping()
    {
        $shippings = shipping::all();
        return view('admin.shipping.shipping',compact('shippings'));
    }


    public function addshipping()
    {


        return view('admin.shipping.admin_addshipping');
    }

    public function insertshipping(Request $request)
    {

        $shippings = new Shipping;
        $shippings->shipping_charge = $request->shipping_charge;
        $shippings->description = $request->description;
        $shippings->save();

        return redirect('admin/shipping');
    }


    public function editshipping(Request $request,Shipping $shipping)
    {
        $id = $request->id;
        $shippings = Shipping::findOrFail($id);

        return view('admin.shipping.admin_editshipping',compact('shippings'));
    }


    public function updateshipping(Request $request,Shipping $shipping)
    {
        $id = $request->id;

        $data = array(

            'shipping_charge'=>$request->shipping_charge,
            'description'=>$request->description,
        );
        $shippings = Shipping::findOrFail($id);

        
        $shippings->update($data);
        return redirect('admin/shipping');

    }


    public function deleteshipping(Request $request, $id)
    {
        $model = Shipping::find($id);
       
        $model->delete();

        return redirect()->back()->with('msg', 'Deleted');
    }
}
