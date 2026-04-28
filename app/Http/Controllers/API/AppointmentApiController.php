<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
class AppointmentApiController extends Controller
{

    public function show(Request $request){
        $appointment = DB::table('myappointments')->get();
        if (!empty($appointment)) {
            return response()->json(['status' => true, 'data' => $appointment]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
     public function overview(Request $request){
        $overview = DB::table('opdoverviews')->get();
        if (!empty($overview)) {
            return response()->json(['status' => true, 'data' => $overview]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
     }
        public function visit(Request $request){
        $visit = DB::table('opdvisits')->get();
        if (!empty($visit)) {
            return response()->json(['status' => true, 'data' => $visit]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
    public function lab(Request $request){
        $lab = DB::table('labinvestings')->get();
        if (!empty($lab)) {
            return response()->json(['status' => true, 'data' => $lab]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
    public function timeline(Request $request){
        $timelines = DB::table('timelines')->get();
        if (!empty($timelines)) {
            return response()->json(['status' => true, 'data' => $timelines]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
     public function live(Request $request){
        $live = DB::table('liveconsultants')->get();
        if (!empty($live)) {
            return response()->json(['status' => true, 'data' => $live]);
        } else {
            return response()->json(['status' => false, 'message' => 'something went wrong']);
        }
    }
    
    
   
}
