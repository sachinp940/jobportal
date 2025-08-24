<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Job;
use App\Models\JobType;
use Illuminate\Http\Request;


class JobController extends Controller
{
    public function index()
    {
     $category=Category::orderBy('name','asc')->where('status',1)->get();
     $jobtype=JobType::orderBy('name','asc')->where('status',1)->get();
    //  $job=Job::orderBy('created_at','desc')->with('jobType')->where('status',1)->get();
    $job = Job::orderBy('created_at','desc')->with('jobtype')->where('status',1)->get();

      return view('front.jobs',compact('category','jobtype','job'));
    }

     public function jobdetails($id)
     {
        $job = Job::with('jobtype')->findOrFail($id);
        // dd($job);
        // $category = Category::where('status', 1)->get();
        // $jobtype = JobType::where('status', 1)->get();

        return view('front.jobdetails', compact('job',));
     }

}
