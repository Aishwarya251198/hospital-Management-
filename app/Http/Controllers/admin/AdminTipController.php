<?php



namespace App\Http\Controllers\admin;



use App\Http\Controllers\Controller;

use App\Models\Tip;

use Illuminate\Http\Request;



class AdminTipController extends Controller

{

    public function tips()

    {

        $tip = Tip::all();

        return view('admin.tip.admin_tip', compact('tip'));

    }

    public function addtips()

    {
     return view('admin.tip.admin_addtip');

    }



    public function inserttips(Request $request)

    {
        $tip = new Tip;
        $tip->price = $request->price;
        $tip->save();
        return redirect('admin/tip');

    }

    public function edittips(Request $request,Tip $tip)

    {

        $id = $request->id;
        $tip = Tip::findOrFail($id);
        return view('admin.tip.admin_edittip',compact('tip'));

    }

    public function updateTips(Request $request, Tip $tip)
    {

        $id = $request->id;
        $data = array(
            'price'=>$request->price,
        );

        $tip = Tip::findOrFail($id);

        $tip->update($data);

        return redirect('admin/tip');



    }


    public function deletetips(Request $request, $id)

    {

        $model = Tip::find($id);
        $model->delete();



        return redirect()->back()->with('msg', 'Tip Deleted');

    }





}

