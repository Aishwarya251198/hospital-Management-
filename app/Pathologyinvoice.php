<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pathologyinvoice extends Model
{
    public $table = "pathologyinvoices";
    public $fillable = ['id','pname','adrs','mblnmbr','othercharges','patientno','tot','sgst','cgst','igst','gtot','discount','created_at','updated_at'

];
}
