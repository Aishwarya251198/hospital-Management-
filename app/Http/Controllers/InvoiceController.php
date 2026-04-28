<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Appointment;
use App\Models\invdetails;
use App\Models\ivoice;
use App\inpatient;
use App\Pathology;



use App\Patients;

use App\Ward;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    //
    public function index(){
        $appointment=new Appointment();
        return view('invoice.print', ['appointment' => $appointment]);

    }
    public function printinvoice($invno)
    {
        $data = DB::table('invdetails')
        ->where('patientno', $invno)->get();
        $invdata = DB::table('invoice')
        ->where('patientno', $invno)
        ->get();

        return view('invoice.print',compact('data','invdata'));
    }

    public function invoice()
    {
        $user = Auth::user();
        $data = DB::table('wards')
                    ->select('*')
                    ->join('users', 'wards.doctor_id', '=', 'users.id')
                    ->get();
        $userlist = DB::table('users')
        ->where('user_type', '=', 'doctor')
        ->get();
        $prodlist = DB::table('pharmacies')->get();

        $inpatient=DB::table('inpatients')->get();
        $offexp = ivoice::latest()->paginate(5);

        return view('invoice.create', ['title' => "Patient Billing",'data'=>$data, 'userlist' => $userlist , 'inpatient' => $inpatient, 'prodlist' => $prodlist, 'offexp' => $offexp]);
    }

    public function billPatientValid(Request $request)
    {

        $pNum = $request->pNum;


            $patient = DB::table('patients')
            ->join('appointments', 'patients.id', '=', 'appointments.patient_id')
            ->select('patients.id as id', 'patients.name as name', 'patients.sex as sex', 'patients.address as address', 'patients.occupation as occ', 'patients.telephone as tel', 'patients.nic as nic', 'appointments.admit as ad',
            'patients.bod as bod','appointments.number as appnum','appointments.doctor_id as D1', 'patients.updated_at')
            ->whereRaw(DB::Raw("appointments.admit='YES' and appointments.number='$pNum'"))
            ->first();

            if ($patient) {

            return response()->json([
                'exist' => true,
                'name' => $patient->name,
                'sex' => $patient->sex,
                'address' => $patient->address,
                'occupation' => $patient->occ,
                'telephone' => $patient->tel,
                'nic' => $patient->nic,
                'age' => Patients::find($patient->id)->getAge(),
                'id' => $patient->id,
            ]);

        }

        else
        {

        $patient = DB::table('patients')
                        ->join('appointments', 'patients.id', '=', 'appointments.patient_id')
                        ->select('patients.id as id', 'patients.name as name', 'patients.sex as sex', 'patients.address as address', 'patients.occupation as occ', 'patients.telephone as tel', 'patients.nic as nic', 'appointments.admit as ad', 'patients.bod as bod','appointments.number as appnum','appointments.doctor_id as D1')
                        ->whereRaw(DB::Raw("appointments.admit='YES' and patients.id='$pNum'"))
                        ->first();
        if ($patient) {

            return response()->json([
                'exist' => true,
                'name' => $patient->name,
                'sex' => $patient->sex,
                'address' => $patient->address,
                'occupation' => $patient->occ,
                'telephone' => $patient->tel,
                'nic' => $patient->nic,
                'age' => Patients::find($patient->id)->getAge(),
                'id' => $patient->id,
            ]);
        } else {
            return response()->json([
                'exist' => false,
            ]);
        }
    }
}

    public function storebilling(Request $request)
    {
        $request->validate([
            'pname' => 'required',
            'patientno' => 'required',
            'sgst' => 'required',
            'cgst' => 'required',
            'gtot' => 'required',
            'doctor' => 'required',
            'addmore.*.medicinename' => 'required',
            'addmore.*.qty' => 'required',
            'addmore.*.price' => 'required',
            'addmore.*.tax' => 'required',
            'addmore.*.amt' => 'required',
        ]);
        $data = array(
            'pname'=> $request->input("pname"),
            'patientno'=>$request->patientno,
            'reg_pnic'=>$request->reg_pnic,
            'doctor'=>$request->doctor,
            'tot'=>$request->tot,
            'sgst'=>$request->sgst,
            'cgst'=>$request->cgst,
            'discount'=>$request->discount,
            'gtot'=>$request->gtot,
            'adrs'=>$request->adrs,
            'mblnmbr'=>$request->mblnmbr,
            'othercharges'=>$request->othercharges,
        );

//dd($data);
       ivoice::create($data);


        foreach ($request->addmore as $key => $value) {
            $order = new invdetails();
            $order->patientno = $request->patientno;
            $order->medicinename =  $request->addmore[$key]['medicinename'];
            $order->qty = $request->addmore[$key]['qty'];
            $order->price = $request->addmore[$key]['price'];
            $order->tax = $request->addmore[$key]['tax'];
            $order->amt = $request->addmore[$key]['amt'];
            $order->save();
        }

        return redirect()->route('invoice')->with('regpsuccess', "Pharmacy Billing Successfully");
    }

}
