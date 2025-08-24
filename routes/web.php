<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\JobController;

Route::get('/', function () {
    return view('welcome');
});

 route::get('/',[HomeController::class,'index'])->name('home');
 route::get('/account.register',[AccountController::class,'registration'])->name('accountregistration');
 route::post('/account.processregistration',[AccountController::class,'processregistration'])->name('accountprocessregistration');
 route::get('/account.login',[AccountController::class,'login'])->name('account.login');
 route::post('/account.loginprocess',[AccountController::class,'loginprocess'])->name('accountloginprocess');
 route::get('/account.profile',[AccountController::class,'profile'])->name('account.profile');
 route::get('/account.logout',[AccountController::class,'logout'])->name('account.logout');

  route::post('/account.updateprofile',[AccountController::class,'updateprofile'])->name('account.updateprofile');
  route::get('/account.updateprofilepic',[AccountController::class,'updateprofilepic'])->name('account.updateprofilepic');


  route::get('/account.createjob',[AccountController::class,'cratejob'])->name('account.createjob');
  route::post('/account.savejobs',[AccountController::class,'savejobs'])->name('account.savejobs');
  route::get('/account.savedjobsget',[AccountController::class,'savedjobsget'])->name('account.savedjobsget');
  route::get('/account.editjobs/{id}',[AccountController::class,'editjobs'])->name('account.editjobs');
  Route::put('/account/updatejob/{id}', [AccountController::class, 'updatejob'])->name('account.updatejob');
  Route::get('/account/deletejob/{id}', [AccountController::class, 'deletejob'])->name('account.deletejob');
  Route::post('/account.updatepasword', [AccountController::class, 'updatepasword'])->name('account.updatepasword');


  // JobCOntroller
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs');
    Route::get('/jobdetails/{id}', [JobController::class, 'jobdetails'])->name('jobdetails');





