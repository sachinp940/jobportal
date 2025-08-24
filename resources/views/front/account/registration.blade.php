
@extends('front.layouts.app')
@section('main')
<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-5">
                    <h1 class="h3">Register</h1>
                    <form action="" name="registrationForm" id="registrationForm">
                        @csrf
                        <div class="mb-3">
                            <label for="" class="mb-2">Name*</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name"  autocomplete="name">
                        </div>
                        <div class="mb-3">
                            <label for="" class="mb-2">Email*</label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email"  autocomplete="email">
                        </div>
                        <div class="mb-3">
                            <label for="" class="mb-2">Password*</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password" autocomplete="new-password">
                        </div>
                        <div class="mb-3">
                            <label for="" class="mb-2">Confirm Password*</label>
                            <input type="password" name="confirm_name" id="confirm_name" class="form-control" placeholder="Enter Password" autocomplete="new-password">
                        </div>
                        <button class="btn btn-primary mt-2"  namw="submit" type="submit">Register</button>
                    </form>
                </div>
                <div class="mt-4 text-center">
                    <p>Have an account? <a  href="login.html">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('customJs')
<script>

 $("#registrationForm").submit(function(e){
    e.preventDefault();
    $.ajax({
        url:'{{route("accountprocessregistration")}}',
        type:'post',
        data: $('#registrationForm').serialize(),
        dataType:'json',
        success:function(response){
           if(response.status){
        // Show success alert
        alert(response.message);

        // Reset form

        $('#registrationForm')[0].reset();
    }
     else {
        // Show validation errors
        let errors = response.errors;
        let errorMessages = '';
        $.each(errors, function(field, messages){
            errorMessages += messages.join(', ') + '\n';
        });
        alert(errorMessages);
    }
        }

    });

 });

</script>

@endsection