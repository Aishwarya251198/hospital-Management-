<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use App\Models\Review;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function review(){
       $review = Review::where('status',1)->get();
        return view('admin.review.review',compact('review'));

    }
}
