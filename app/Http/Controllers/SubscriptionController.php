<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Subscription;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Session;

use SweetAlert;

class SubscriptionController extends Controller

{
  public function index()

  {
    $title='Add Subscription';

    $subscription = Subscription::get();

    return view('subscription.index',['subscription' => $subscription,'title' => $title]);

  }



  public function create() {



    return view('subscription.create');

}



public function store(Request $request)

  {

    $data = $request->all();
    $result = new Subscription;
    $result->name = $data['name'];
    $result->price = $data['price'];
    $result->frequency = $data['frequency'];
    $result->trialdays = $data['trialdays'];
    if(isset($data['opd'])){

        $result->opd = $data['opd'];

    }
    if(isset($data['ipd'])){

        $result->ipd = $data['ipd'];

    }
    if(isset($data['pharmacy'])){

        $result->pharmacy = $data['pharmacy'];

    }
    if(isset($data['pathology'])){

        $result->pathology = $data['pathology'];

    }



    $result->save();

    session()->flash('msg', 'Successfully insert the operation.');

    return redirect()->route('subscription');

  }



  public function update(Request $request, $id)

  {

    $data = $request->all();



    $result = Subscription::find($id);
    $result->name = $data['name'];
    $result->price = $data['price'];
    $result->frequency = $data['frequency'];
    $result->trialdays = $data['trialdays'];
    if(isset($data['ipd'])){

        $result->ipd = $data['ipd'];

    }
    else{

    $result->ipd = 0;

    }
    if(isset($data['opd'])){

        $result->opd = $data['opd'];

    }
    else{

    $result->opd = 0;

    }
    if(isset($data['pharmacy'])){

        $result->pharmacy = $data['pharmacy'];

    }
    else{

    $result->pharmacy = 0;

    }
    if(isset($data['pathology'])){

        $result->pathology = $data['pathology'];

    }
    else{

    $result->pathology = 0;

    }
    $result->save();

    session()->flash('msg', 'Successfully update the operation.');

    return redirect()->route('subscription');

   // return redirect()->route('banner-list.index');

  }
  public function edit($id)

  {
    $title='Edit User Type';

    $profile = Subscription::find($id);

    return view('subscription.edit', ['profile' => $profile,'title' => $title]);

    //  return redirect()->route('image')->wtih('result',$result);

  }
  public function destroy($id) {

    $Subscription = Subscription::find($id);

    $Subscription->delete();

    session()->flash('msg', 'Successfully Delete the operation.');

    return redirect()->route('subscription');

}
  public function show() {

    $data = Subscription::get();

    return view('subscription.index',['data' => $data]);

}







}

