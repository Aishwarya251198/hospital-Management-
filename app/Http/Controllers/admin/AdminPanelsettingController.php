<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Panelsetting;
use Illuminate\Http\Request;

class AdminPanelsettingController extends Controller
{
    public function aboutus()
    {
    
    $aboutus = Panelsetting::where('name','aboutus')->first();
    return view('admin.panel.aboutus',compact('aboutus'));

    }

    public function updateaboutus(Request $request)
    {
        $name = $request->name;
        $aboutus = $request->aboutus;
      Panelsetting::where('name',$name)
        ->update(['value' => $aboutus]);
        
        return redirect()->back()->with('msg', 'AboutUs Updated');

    }

    public function contactus()
    {
    
    $contactus = Panelsetting::where('name','contactus')->first();
    return view('admin.panel.contactus',compact('contactus'));

    }

    public function updatecontact(Request $request)
    {
    
        $name = $request->name;
        $contactus = $request->contactus;
      Panelsetting::where('name',$name)
        ->update(['value' => $contactus]);
        
        return redirect()->back()->with('msg', 'ContactUs Updated');

    }

    public function termsconditions()
    {
    
    $termsconditions = Panelsetting::where('name','termsconditions')->first();
    return view('admin.panel.termscondition',compact('termsconditions'));

    }

    public function updateterms(Request $request)
    {
    
        $name = $request->name;
        $terms = $request->terms;
      Panelsetting::where('name',$name)
        ->update(['value' => $terms]);
        
        return redirect()->back()->with('msg', 'Terms&Conditions Updated');

    }

    public function privacypolicy()
    {
    
    $privacy = Panelsetting::where('name','privacypolicy')->first();
    return view('admin.panel.privacy',compact('privacy'));

    }

    public function updateprivacy(Request $request)
    {
    
        $name = $request->name;
        $privacy = $request->privacy;
      Panelsetting::where('name',$name)
        ->update(['value' => $privacy]);
        
        return redirect()->back()->with('msg', 'Privacy Policy Updated');

    }
}
