@extends('front.layouts.app')
@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Account Settings</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
         @include('front.account.sidebar')
            <div class="col-lg-9">
                <div class="card border-0 shadow mb-4">
                   <form action="{{ route('account.updateprofile') }}" method="post" id="Userform" name="Userform">
                        @csrf


                    <div class="card-body  p-4">
                        <h3 class="fs-4 mb-1">My Profile</h3>
                        <div class="mb-4">
                            <label for="" class="mb-2">Name*</label>
                            <input type="text" name="name" value="{{$user->name}}" id="name" placeholder="Enter Name" class="form-control" value="">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Email*</label>
                            <input type="text" value="{{$user->email}}" name="email" id="email"placeholder="Enter Email" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Designation*</label>
                            <input type="text" name="designation" value="{{$user->designation}}" id="designation"placeholder="Designation" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Mobile*</label>
                            <input type="text"name="mobile" value="{{$user->mobile}}" id="mobile" placeholder="Mobile" class="form-control">
                        </div>
                    </div>
                    <div class="card-footer  p-4">
                        <button type="submit"  name="submit" class="btn btn-primary">Update</button>
                    </div>
                  </form>
                </div>

                <div class="card border-0 shadow mb-4">
                    <form method="post" id=uupdatepasword name="updatepasword" action="{{ route('account.updatepasword') }}">
                        @csrf
                        <div class="card-body p-4">
                        <h3 class="fs-4 mb-1">Change Password</h3>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @elseif (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <div class="mb-4">
                            <label for="" class="mb-2">Old Password*</label>
                            <input type="password" name="old_password" placeholder="Old Password" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">New Password*</label>
                            <input type="password" name="new_password" placeholder="New Password" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Confirm Password*</label>
                            <input type="password" name="new_password_confirmation" placeholder="Confirm Password" class="form-control">
                        </div>
                    </div>

                    <div class="card-footer  p-4">
                        <button type="submit" name="submit" class="btn btn-primary">Update</button>
                    </div>
                    </form>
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
                <button type="submit"name="update" type="update" class="btn btn-primary mx-3">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection()

@section('customJs')
<script type="text/javascript">

    $('#profilePic').submit(function(e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        url: '{{ route("account.updateprofilepic") }}',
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

