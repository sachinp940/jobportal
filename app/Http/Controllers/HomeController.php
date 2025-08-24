<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobType;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class HomeController extends Controller
{
    public function index()
    {
      $categories= Category::orderBy('name','asc')->where('status',1)->get();
      // $jobtype= JobType::orderBy('name','asc')->where('status',1)->get();
      $job= Job::where('status',1)->where('isfeatured',0)->get();
      return view('front.home',compact('categories','job'));
    }

}
