<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ivoice extends Model
{
    public $table = "invoice";
    public $fillable = ['id','pname','adrs','mblnmbr','othercharges','patientno','tot','sgst','cgst','igst','gtot','discount','created_at','updated_at'

];
}

