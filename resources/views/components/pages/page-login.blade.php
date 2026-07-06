@extends('master')
@section('title','login')
@section('body')
<main class="background">
    <div class="container">

        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">

                        {{-- <div class="d-flex justify-content-center py-4">
                            <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center w-auto">
                        <img src="{{ asset('img/logo.png') }}" alt="">
                        <span class="d-none d-lg-block">PerPPC</span>
                        </a>
                    </div> --}}

                    <div class="card mb-3">

                        <div class="card-body opacity8">

                            <div class="pt-4 pb-2">
                                <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                                <p class="text-center small">Enter your username & password to login</p>
                            </div>

                            <form id="user-login-form" class="row g-3 needs-validation" novalidate>

                                <div class="col-12 login-container">
                                    <div class="login-error-display display-error-email">
                                        <div class="w-full email-warning"></div>
                                    </div>
                                    <label for="yourUsername" class="form-label">Email</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text" id="inputGroupPrepend">@</span>
                                        <input type="text" name="email" class="form-control" id="yourUsername" required>
                                        {{-- <div class="invalid-feedback">Please enter your username.</div>  --}}
                                    </div>
                                </div>

                                <div class="col-12 login-container">
                                    <div class="login-error-display display-error-password">
                                        <div class="w-full password-warning"></div>
                                    </div>
                                    <label for="yourPassword" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" id="yourPassword" required>
                                    {{-- <div class="invalid-feedback">Please enter your password!</div>  --}}
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
                                        <label class="form-check-label" for="rememberMe">Remember me</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100" type="button" id="login-submit">Login</button>
                                </div>
                                <div class="col-12">
                                    <p class="small mb-0">{{ "Don't have account?" }} <a href="{{ route('register') }}">Create an account</a></p>
                                </div>
                            </form>

                        </div>
                    </div>

                    <div class="credits">
                        <!-- All the links in the footer should remain intact. -->
                        <!-- You can delete the links only if you purchased the pro version. -->
                        <!-- Licensing information: https://bootstrapmade.com/license/ -->
                        <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                        {{-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>  --}}
                    </div>

                </div>
            </div>
    </div>

    </section>

    </div>
</main><!-- End #main -->

{{-- <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>  --}}

@endsection
@section('scripts')
<script>
    $(document).ready(function() {
        $("#login-submit").click(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var formData = $("#user-login-form").serialize() + "&_token=" + csrfToken;

            $.ajax({
                type: "POST"
                , url: "{{ route('userLogin') }}"
                , data: formData
                , dataType: "json"
                , success: function(response) {
                    console.log(response)
                    if (response.status) {
                        // Redirect to dashboard on successful login
                        window.location.href = "{{ route('dashboard') }}";
                    } else {
                        // Handle errors when email and password don't match
                        displayError('.email-warning', response.errors ? response.errors.email : '');
                        displayError('.password-warning', response.errors ? response.errors.password : '');
                    }
                }
                , error: function(xhr) {
                    // Handle other errors like validation errors
                    var errors = xhr.responseJSON ? xhr.responseJSON.errors : {};

                    // Show/hide error messages using the css method
                    $('.display-error-email').css('display', errors['email'] ? 'block' : 'none');
                    $('.display-error-password').css('display', errors['password'] ? 'block' : 'none');
                    $('.login-error-display').fadeOut(4000)
                    // Display validation errors
                    displayError('.email-warning', errors['email']);
                    displayError('.password-warning', errors['password']);
                }
            });
        });

        function displayError(element, message) {
            // Display error message in the specified element
            $(element).html(message || '');
        }

    });

</script>
@endsection
