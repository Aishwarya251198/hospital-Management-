<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Addusertype;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Session;

use SweetAlert;

class AddusertypeController extends Controller

{

  public function index()

  {
    $title='Add User Type';

    $usertype = Addusertype::get();
  
    return view('addusertype.index',['usertype' => $usertype,'title' => $title]);

  }



  public function create() {



    return view('usertype.create');

}



public function store(Request $request)

  {

    $data = $request->all();
    $result = new Addusertype;
    $result->addusertype = $data['addusertype'];

    $result->save();

    session()->flash('success', 'Successfully insert the operation.');

    return redirect()->route('usertype');

  }



  public function update(Request $request, $id)

  {

    $data = $request->all();



    $result = Addusertype::find($id);

    $result->addusertype = $data['addusertype'];

   

    $result->save();

    session()->flash('success', 'Successfully update the operation.');

    return redirect()->route('usertype');

   // return redirect()->route('banner-list.index');

  }
  public function edit($id)

  {
    $title='Edit User Type';

    $profile = Addusertype::find($id);

    return view('addusertype.edit', ['profile' => $profile,'title' => $title]);

    //  return redirect()->route('image')->wtih('result',$result);

  }
  public function destroy($id) {

    $usertype = Addusertype::find($id);

    $usertype->delete();

    session()->flash('msg', 'Successfully Delete the operation.');

    return redirect()->route('usertype');

}
  public function show() {

    $data = Addusertype::get();

    return view('usertype.index',['data' => $data]);

}







}

