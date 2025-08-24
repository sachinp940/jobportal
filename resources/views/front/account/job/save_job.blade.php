@extends('front.layouts.app')
@section('main')
<section class="section-5 bg-2">
   <div class="container py-5">
   <div class="row">
      <div class="col">
         <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
               <li class="breadcrumb-item"><a href="#">Home</a></li>
               <li class="breadcrumb-item active">Saved Jobs</li>
            </ol>
         </nav>
      </div>
   </div>
   <div class="row">
      @include('front.account.sidebar')
      <div class="col-lg-9">
         <div class="col-lg-9">
            <div class="card border-0 shadow mb-4 p-3">
               <div class="card-body card-form">
                  <h3 class="fs-4 mb-1">Saved Jobs</h3>
                  <div class="table-responsive">
                     <table class="table ">
                        <thead class="bg-light">
                           <tr>
                              <th scope="col">Title</th>
                              <th scope="col">Job Created</th>
                              <th scope="col">Applicants</th>
                              <th scope="col">Status</th>
                              <th scope="col">Action</th>
                           </tr>
                        </thead>
                        <tbody class="border-0">
                           @foreach($jobs as $job)
                           <tr class="active">
                              <td>
                                 <div class="job-name fw-500">{{$job->title}} </div>
                                 <div class="info1">{{$job->location}}.</div>
                              </td>
                              <td>{{\carbon\carbon::parse($job->created_at)->format('d M,Y')}}</td>
                              <td>{{$job->application}}</td>
                              <td>
                                 @if($job->status==1)
                                 <div class="job-status text-capitalize">active</div>
                                 @else
                                 <div class="job-status text-capitalize">inactive</div>
                                 @endif
                              </td>
                              <td>
                                 <div class="action-dots float-end">
                                    <a href="#" class="" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                       <li><a class="dropdown-item" href="job-detail.html"> <i class="fa fa-eye" aria-hidden="true"></i> View</a></li>
                                       <li><a class="dropdown-item" href="{{route('account.editjobs',$job->id)}}"><i class="fa fa-trash" aria-hidden="true"></i> Edit</a></li>
                                       <li><a class="dropdown-item" href="{{route('account.deletejob',$job->id)}}"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           @endforeach
                        </tbody>
                     </table>
                     <div class="d-flex justify-content-center mt-3">
                        {{ $jobs->links() }}
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title pb-0" id="exampleModalLabel">Change Profile Picture</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form>
               <div class="mb-3">
                  <label for="exampleInputEmail1" class="form-label">Profile Image</label>
                  <input type="file" class="form-control" id="image"  name="image">
               </div>
               <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-primary mx-3">Update</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
               </div>
            </form>
         </div>
      </div>
   </div>

</div>
@endsection