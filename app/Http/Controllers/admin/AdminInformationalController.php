<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminInformationalController extends Controller
{
    //

    public function registerusers(){

        return view('admin.admin_register');
    }
}
