<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\HR;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Session;

use SweetAlert;

class HrController extends Controller

{
  public function index()

  {
    $title='Add Employee Details';

    $hr = HR::get();

    return view('hr.index',['hr' => $hr,'title' => $title]);

  }



  public function create() {



    return view('hr.create');

}



public function store(Request $request)

  {

    $data = $request->all();
    $result = new HR;
    $result->employeename = $data['employeename'];
    $result->checkin = $data['checkin'];
    $result->checkout = $data['checkout'];
    $result->salary = $data['salary'];
    $result->leavedate = $data['leavedate'];


    $result->save();

    session()->flash('success', 'Successfully insert the operation.');

    return redirect()->route('hr');

  }



  public function update(Request $request, $id)

  {

    $data = $request->all();



    $result = HR::find($id);
    $result->employeename = $data['employeename'];
    $result->checkin = $data['checkin'];
    $result->checkout = $data['checkout'];
    $result->salary = $data['salary'];
    $result->leavedate = $data['leavedate'];



    $result->save();

    session()->flash('success', 'Successfully update the operation.');

    return redirect()->route('hr');

   // return redirect()->route('banner-list.index');

  }
  public function edit($id)

  {
    $title='Edit User Type';

    $profile = HR::find($id);

    return view('hr.edit', ['profile' => $profile,'title' => $title]);

    //  return redirect()->route('image')->wtih('result',$result);

  }
  public function destroy($id) {

    $hr = HR::find($id);

    $hr->delete();

    session()->flash('success', 'Successfully Delete the operation.');

    return redirect()->route('hr');

}
  public function show() {

    $data = HR::get();

    return view('hr.index',['data' => $data]);

}







}

