<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\JobType;
use App\Models\Job;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http; // <-- add this




use Illuminate\Support\Facades\Redis;

class AccountController extends Controller
{
  public function registration()
  {
   return view('front.account.registration');
  }


   public function processregistration(Request $request)
   {
    $validator=Validator::make($request->all(),[
        'name'=>'required',
         'email' => 'required|email|unique:users,email',
        'password'=>'required',
        'confirm_name' => 'required|same:password',
    ]);
       if ($validator->passes()) {
        // Insert user into database
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password); // always hash passwords
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Registration successful!',
        ]);
    }
    else
    {
        return response()->json([
         'status'=>false,
         'errors'=>$validator->errors(),
        ]);

    }
   }
   public function login()
   {
     return view('front.account.login');
   }

    public function loginprocess(Request $request)
    {
    $validator=Validator::make($request->all(),[
      'email'=>'required',
      'password'=>'required',
    ]);

    if($validator->passes())
    {
      if(Auth::attempt(['email'=>$request->email,'password'=> $request->password]))
      {
        return redirect()->route('account.profile');
      }
      else
      {
      return redirect()->route('account.login')->with('error','eihter email or password is incorrect');
      }
    }
    else{
     return redirect()->route('account.login')->withErrors($validator)->withInput($request->only('email'));
    }


    }

    // public function loginprocess(Request $request)
    // {
    //     // 1) Validate fields + require captcha checkbox
    //     $validator = Validator::make($request->all(), [
    //         'email'                 => ['required', 'email'],
    //         'password'              => ['required'],
    //         'g-recaptcha-response'  => ['required'],
    //     ], [
    //         'g-recaptcha-response.required' => 'Please confirm you are not a robot.',
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()
    //             ->route('account.login')
    //             ->withErrors($validator)
    //             ->withInput($request->only('email'));
    //     }

    //     // 2) Verify with Google
    //     $captchaResponse = Http::asForm()->post(
    //         'https://www.google.com/recaptcha/api/siteverify',
    //         [
    //             'secret'   => config('services.recaptcha.secret_key'),
    //             'response' => $request->input('g-recaptcha-response'),
    //             'remoteip' => $request->ip(),
    //         ]
    //     )->json();

    //     if (!data_get($captchaResponse, 'success')) {
    //         return redirect()
    //             ->route('account.login')
    //             ->withErrors(['captcha' => 'Captcha verification failed. Please try again.'])
    //             ->withInput($request->only('email'));
    //     }

    //     // 3) Attempt login
    //     if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
    //         $request->session()->regenerate(); // security best-practice
    //         return redirect()->route('account.profile');
    //     }

    //     // 4) Wrong credentials
    //     return redirect()
    //         ->route('account.login')
    //         ->with('error', 'Either email or password is incorrect')
    //         ->withInput($request->only('email'));
    // }


     public function profile()
     {
      $id= Auth::id();
      // dd($id);
      $user=User::where('id',$id)->first();
      // dd($user);

      return view('front.account.profile',compact('user'));
     }

      public function updateprofile(Request $request)
      {
        $id=Auth::user()->id;
       $validator=Validator::make($request->all(),[
       'email' => 'required|email|unique:users,email,' . $id,
       'name'=>'required',
       'designation' => 'required',
        'mobile' => 'required',
       ]);

       if($validator->passes ())
       {
        //  $user = new User();
        $user= User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->designation = $request->designation;
        $user->mobile = $request->mobile;

        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'profile successful!',
        ]);
        session()->flash('success','profile successful');
       }
       else{
         return response()->json([
            'status' => false,
            'message' => 'Profile Not  successful!',
        ]);

       }
      }

      //  public function updateprofilepic(Request $request)
      //  {
      //  }


    public function updateprofilepic(Request $request)
{
    $user = Auth::user(); // get the logged in user

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'User not authenticated.'
        ]);
    }

    // validate
    $validator = Validator::make($request->all(), [
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // handle file upload
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $path = public_path('uploads/profile');

        // create directory if not exists
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        // move image
        $image->move($path, $filename);

        // delete old profile image if it exists
        if ($user->profile_pic && file_exists($path . '/' . $user->profile_pic)) {
            unlink($path . '/' . $user->profile_pic);
        }

        // update user's profile_pic in DB
        $user->profile_pic = $filename;
        $user->save(); // 👈 make sure this line is being reached
    }

    return response()->json([
        'status' => true,
        'message' => 'Profile picture updated successfully.'
    ]);
}



     public function logout()
     {
      Auth::logout();
      return redirect()->route('account.login');
     }


      public function cratejob()
      {
         $categories=Category::orderBy('name','asc')->where('status',1)->get();
         $jobtype=JobType::orderBy('name','asc')->where('status',1)->get();
          return view('front.account.job.create',compact('categories','jobtype'));
      }

       public function savejobs(Request $request)
       {
        $validator=Validator::make($request->all(),[
            'title'=>'required',
            'category'=>'required',
            'jobtype'=>'required',
            'location'=>'required',
            'company_name'=>'required',
            'company_location'=>'required',
            'company_website'=>'required',
            'description'=>'required',
            'qualification'=>'required',
            'keyword'=>'required',
        ]);

        if($validator->passes())
        {
          // Save job logic here


        $Job= new Job();;
        $Job->title = $request->title;
        $Job->category_id = $request->category;
        $Job->job_type_id  = $request->jobtype ;
        $Job->vacancy  = $request->vacancy;
        $Job->user_id  = Auth::user()->id; // Assuming you want to save the authenticated user's ID
        $Job->salary  = $request->salary;
        $Job->responsbility  = $request->responsbility;
        $Job->benefits  = $request->benefits;
        $Job->experience  = $request->experience;
        $Job->location = $request->location;
        $Job->description = $request->description;
        $Job->qualification = $request->qualification;
        $Job->keyword = $request->keyword;
        $Job->company_name = $request->company_name;
        $Job->company_location = $request->company_location;
        $Job->company_website = $request->company_website;

        $Job->save();
                // dd($Job);

          return response()->json([
              'status' => true,
              'message' => 'Job created successfully!',
          ]);
        }
        else
        {
          return response()->json([
              'status' => false,
              'errors' => $validator->errors(),
          ]);
        }
       }


        public function savedjobsget()
        {
        $jobs = Job::where('user_id', Auth::id())->with('jobtype')->paginate(10);
        // dd($jobs);
        return view('front.account.job.save_job',compact('jobs'));
        }


         public function  editjobs(Request $request,$id)
         {
            // $id = Auth::id();
            // $user = User::where('id', $id)->first();
            $user = Auth::user(); // get the current user
            $categories = Category::orderBy('name', 'asc')->where('status', 1)->get();
            $jobtype = JobType::orderBy('name', 'asc')->where('status', 1)->get();
            $job = Job::where('id', $id)->where('user_id', $user->id)->firstOrFail();
            return view('front.account.job.edit', compact('user', 'categories', 'jobtype','job'));
         }


          public function updatejob(Request $request ,$id)
          {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'category' => 'required',
                'jobtype' => 'required',
                'location' => 'required',
                'company_name' => 'required',
                'company_location' => 'required',
                'company_website' => 'required',
                'description' => 'required',
                'qualification' => 'required',
                'keyword' => 'required',
            ]);

            if ($validator->passes()) {
                $job = Job::findOrFail($id);
                $job->title = $request->title;
                $job->category_id = $request->category;
                $job->job_type_id = $request->jobtype;
                $job->vacancy = $request->vacancy;
                $job->user_id = Auth::user()->id; // Assuming you want to save the authenticated user's ID
                $job->salary = $request->salary;
                $job->responsbility = $request->responsbility;
                $job->benefits = $request->benefits;
                $job->experience = $request->experience;
                $job->location = $request->location;
                $job->description = $request->description;
                $job->qualification = $request->qualification;
                $job->keyword = $request->keyword;
                $job->company_name = $request->company_name;
                $job->company_location = $request->company_location;
                $job->company_website = $request->company_website;

                // Save the job
                if ($job->save()) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Job updated successfully!',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Failed to update job.',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors(),
                ]);
            }
          }


    public function deletejob($id)
    {
        $job = Job::findOrFail($id);
        if ($job->user_id !== Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized action.'
            ]);
        }

        if ($job->delete()) {
            return response()->json([
                'status' => true,
                'message' => 'Job deleted successfully!'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete job.'
            ]);
        }
    }


     public function updatepasword(Request $request)
     {
       $validator= Validator::make($request->all(), [
           'old_password' => 'required',
           'new_password' => 'required|min:6|confirmed',
       ]);
       if ($validator->passes()) {
           $user = Auth::user();

           // Check if the current password matches
           if (!Hash::check($request->old_password, $user->password)) {
               return response()->json([
                   'status' => false,
                   'message' => 'Current password is incorrect.'
               ]);
           }

           // Update the password
           $user->password = Hash::make($request->new_password);
           $user->save();
        //    dd($user);

        //    return response()->json([
        //        'status' => true,
        //        'message' => 'Password updated successfully!'
        //    ]);
       }
    //    else {
    //        return response()->json([
    //            'status' => false,
    //            'errors' => $validator->errors()
    //        ]);
    //    }
        return redirect()->back()->with('success', 'Password updated successfully.');
      }
}
