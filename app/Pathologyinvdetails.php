<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pathologyinvdetails extends Model
{
    public $table = "pathologyinvdetails";
    public $fillable = ['id','patientno','testname','reportdays','price','tax','amt','created_at','updated_at'
    ];
}
