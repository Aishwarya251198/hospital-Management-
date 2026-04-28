<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Appointment;
use App\Pathologyinvdetails;
use App\Pathologyinvoice;
use App\inpatient;
use App\Pathology;


use App\Patients;

use App\Ward;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PathologyInvoiceController extends Controller
{
    //
    public function pathologyindex(){
        $appointment=new Appointment();
        return view('pathologyinvoice.print', ['appointment' => $appointment]);

    }
    public function pathologyprintinvoice($invno)
    {
        $data = DB::table('pathologyinvdetails')
        ->where('patientno', $invno)->get();
        $invdata = DB::table('pathologyinvoices')
        ->where('patientno', $invno)
        ->get();

        return view('pathologyinvoice.print',compact('data','invdata'));
    }

    public function pathologyinvoice()
    {
        $user = Auth::user();
        $data = DB::table('wards')
                    ->select('*')
                    ->join('users', 'wards.doctor_id', '=', 'users.id')
                    ->get();
        $userlist = DB::table('users')
        ->where('user_type', '=', 'doctor')
        ->get();
        $prodlist = DB::table('pathologies')->get();

        $inpatient=DB::table('inpatients')->get();
        $offexp = Pathologyinvoice::latest()->paginate(5);

        return view('pathologyinvoice.create', ['title' => "Patient Billing",'data'=>$data, 'userlist' => $userlist , 'inpatient' => $inpatient, 'prodlist' => $prodlist, 'offexp' => $offexp]);
    }

    public function pathologybillPatientValid(Request $request)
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

    public function pathologystorebilling(Request $request)
    {
        $request->validate([
            'pname' => 'required',
            'patientno' => 'required',
            'sgst' => 'required',
            'cgst' => 'required',
            'gtot' => 'required',
            'doctor' => 'required',
            'addmore.*.testname' => 'required',
            'addmore.*.reportdays' => 'required',
            'addmore.*.price' => 'required',
            'addmore.*.tax' => 'required',
            'addmore.*.amt' => 'required',
        ]);
        $data = array(
            'pname'=> $request->input("pname"),
            'patientno'=>$request->patientno,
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
Pathologyinvoice::create($data);


        foreach ($request->addmore as $key => $value) {
            $order = new Pathologyinvdetails();
            $order->patientno = $request->patientno;
            $order->testname =  $request->addmore[$key]['testname'];
            $order->reportdays = $request->addmore[$key]['reportdays'];
            $order->price = $request->addmore[$key]['price'];
            $order->tax = $request->addmore[$key]['tax'];
            $order->amt = $request->addmore[$key]['amt'];
            $order->save();
        }

        return redirect()->route('pathologyinvoice')->with('regpsuccess', "Pathology Billing Successfully");
    }


}
