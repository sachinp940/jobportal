@extends('front.layouts.app')
@section('main')
<section class="section-5 bg-2">
   <div class="container py-5">
   <div class="row">
      <div class="col">
         <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
               <li class="breadcrumb-item"><a href="#">Home</a></li>
               <li class="breadcrumb-item active">Post a Job</li>
            </ol>
         </nav>
      </div>
   </div>
   <div class="row">
      @include('front.account.sidebar')
      <div class="col-lg-9">
         <div class="card border-0 shadow mb-4 ">
            <div class="card-body card-form p-4">
               <h3 class="fs-4 mb-1">Job Details</h3>
               <form action="{{ route('account.updatejob', $job->id) }}" method="post" id="jobForm">
                @csrf
                    @method('PUT')

                  <div class="row">
                     <div class="col-md-6 mb-4">
                        <label for="" class="mb-2">Title<span class="req">*</span></label>
                        <input type="text" value="{{ old('title', $job->title) }}" placeholder="Job Title"  id="title" name="title" class="form-control">
                     </div>
                     <div class="col-md-6  mb-4">
                        <label for="" class="mb-2">Category<span class="req">*</span></label>
                        <select name="category"  class="form-control">
                           <option value="">Select a Category</option>
                           @if($categories->isNotempty())
                           @foreach($categories as $category)
                           <option value="{{$category->id==$category->id}}">{{$category->name}}</option>
                           @endforeach
                           @endif
                        </select>
                     </div>
                  </div>
               <div class="row">
                  <div class="col-md-6 mb-4">
                     <label for="" class="mb-2">Job Nature<span class="req">*</span></label>
                     <select class="form-select" name="jobtype">
                        @if($jobtype->isNotEmpty())
                        @foreach($jobtype as $jobtypes)
                        <option value="{{$jobtypes->id}}">{{$jobtypes->name}}</option>
                        @endforeach
                        @endif
                     </select>
                  </div>
                  <div class="col-md-6  mb-4">
                     <label for="" class="mb-2">Vacancy<span class="req">*</span></label>
                     <input type="number" min="1" value="{{ old('vacancy', $job->vacancy) }}" placeholder="Vacancy" id="vacancy" name="vacancy" class="form-control">
                  </div>
               </div>
               <div class="row">
                  <div class="mb-4 col-md-6">
                     <label for="" class="mb-2">Salary</label>
                     <input type="text" placeholder="Salary"  value="{{ old('salary', $job->salary) }}"id="salary" name="salary" class="form-control">
                  </div>
                  <div class="mb-4 col-md-6">
                     <label for="" class="mb-2">Location<span class="req">*</span></label>
                     <input type="text" placeholder="location"  value="{{ old('location', $job->location) }}" id="location" name="location" class="form-control">
                  </div>
               </div>
               <div class="mb-4">
                  <label for="" class="mb-2">Description<span class="req">*</span></label>
                  <textarea class="form-control" value="" name="description" id="description" cols="5" rows="5" placeholder="Description">{{ old('description',$job->description) }}</textarea>
               </div>
               <div class="mb-4">
                  <label for="" class="mb-2">Benefits</label>
                  <textarea class="form-control" name="benefits"  id="benefits" cols="5" rows="5" placeholder="Benefits">{{ old('benefits', $job->benefits ?? '') }}</textarea>
               </div>
               <div class="mb-4">
                  <label for="" class="mb-2">Responsibility</label>
                  <textarea class="form-control" name="responsbility"  value="" id="responsbility" cols="5" rows="5" placeholder="Responsibility">{{ old('responsbility', $job->responsbility) }}</textarea>
               </div>
               <div class="mb-4">
                  <label for="" class="mb-2">Qualifications</label>
                  <textarea class="form-control" name="qualification"  value=""id="qualifications" cols="5" rows="5" placeholder="Qualifications">{{ old('qualification', $job->qualification) }}</textarea>
               </div>
               <div class="mb-4">
                  <label for="" class="mb-2">Keywords<span class="req">*</span></label>
                  <input type="text" placeholder="keywords"  value="{{ old('keyword', $job->keyword) }}"id="keyword" name="keyword" class="form-control">
               </div>
               <h3 class="fs-4 mb-1 mt-5 border-top pt-5">Company Details</h3>
               <div class="row">
                  <div class="mb-4 col-md-6">
                     <label for="" class="mb-2">Name<span class="req">*</span></label>
                     <input type="text" placeholder="Company Name" value="{{ old('company_name', $job->company_name) }}" id="company_name" name="company_name" class="form-control">
                  </div>
                  <div class="mb-4 col-md-6">
                     <label for="" class="mb-2">Location</label>
                     <input type="text" placeholder="Location" value="{{ old('company_location', $job->company_location) }}"  id="company_location" name="company_location" class="form-control">
                  </div>
               </div>
               <div class="mb-4">
                  <label for="" class="mb-2">Website</label>
                  <input type="text" placeholder="Website" value="{{ old('company_website', $job->company_website) }}" id="company_website" name="company_website" class="form-control">
               </div>
            </div>
            <div class="card-footer  p-4">
               <button type="submit"  name="submit"class="btn btn-primary">Save Job</button>
            </div>
         </div>
          </form>
      </div>
   </div>
</section>
@endsection()


<script type="text/javascript">

    $('#jobForm').submit(function(e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        url: '{{ route("account.savejobs") }}',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            if(response.status) {
                alert(response.message);
                $('#exampleModal').modal('hide');
                location.reload(); // reload to show updated image
            } else {
                let errors = response.errors;
                let errorMessages = '';
                $.each(errors, function(field, messages){
                    errorMessages += messages.join(', ') + '\n';
                });
                alert(errorMessages);
            }
        },
        error: function(xhr){
            alert('Something went wrong.');
        }
    });
});


</script>