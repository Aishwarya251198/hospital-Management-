<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class invdetails extends Model
{
    public $table = "invdetails";
    public $fillable = ['id','patientno','invdate','testname','qty','rate','tax','amt','created_at','updated_at'
    ];
}
