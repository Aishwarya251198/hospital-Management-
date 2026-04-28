<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
class AdminPaymentController extends Controller
{
    public function payment(){
       $payment = Payment::all();
        return view('admin.payment.payment',compact('payment'));

    }
}
