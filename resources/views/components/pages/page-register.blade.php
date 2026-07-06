@extends('master')
@section('title','Register')
@section('body')
    <main class="background">
        <div class="container">

            <section
                class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            {{--  <div class="d-flex justify-content-center py-4">
                                <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
                                    <img src="{{ asset('img/logo.png') }}" alt="">
                                    <span class="d-none d-lg-block">PerPPC</span>
                                </a>
                            </div><!-- End Logo -->  --}}

                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Create an Account</h5>
                                        <p class="text-center small">Enter your personal details to create account</p>
                                    </div>

                                    <form id="createUserForm" class="row g-3 needs-validation" novalidate>
                                        <div class="col-12 register-container">
                                            <div class="register-error-display display-error-name">
                                                <div class="w-full name-warning"></div>
                                            </div>
                                            <label for="yourName" class="form-label">Full Name</label>
                                            <input type="text" name="name" class="form-control" id="name" required>
                                            <div class="invalid-feedback">Please, enter your name!</div>
                                        </div>

                                        <div class="col-12 register-container">
                                            <div class="register-error-display display-error-email">
                                                <div class="w-full email-warning"></div>
                                            </div>
                                            <label for="yourEmail" class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" id="email" required>
                                            <div class="invalid-feedback">Please enter a valid Email address!</div>
                                        </div>

                                        <div class="col-12 register-container">
                                            <div class="register-error-display display-error-password">
                                                <div class="w-full password-warning"></div>
                                            </div>
                                            <label for="yourPassword" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control"
                                                   id="yourPassword" required>
                                            <div class="invalid-feedback">Please enter your password!</div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" name="terms" type="checkbox" value=""
                                                       id="acceptTerms" required>
                                                <label class="form-check-label" for="acceptTerms">I agree and accept the
                                                    <a href="#">terms and conditions</a></label>
                                                <div class="invalid-feedback">You must agree before submitting.</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="button" id="submitBtn">Create
                                                Account
                                            </button>
                                        </div>
                                        <div class="col-12">
                                            <p class="small mb-0">Already have an account? <a
                                                    href="{{ route('login') }}">Log in</a></p>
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

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
@endsection
@section('scripts')
    <script>
        $(document).ready(function () {
            $("#submitBtn").click(function () {
                // Get CSRF token
                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                // Serialize form data and include CSRF token
                var formData = $("#createUserForm").serialize() + "&_token=" + csrfToken;

                // Make AJAX request
                $.ajax({
                    type: "POST"
                    , url: "{{ route('createUser') }}"
                    , data: formData
                    , dataType: "json"
                    , success: function (response) {
                        if (response.status) {
                            window.location.href = "{{ route('login') }}"
                        }
                        // Handle success response
                        console.log(response);

                        // You can redirect or show a success message here
                    }
                    , error: function (xhr, status, error) {
                        // Handle error response
                        var errors = xhr.responseJSON.errors;
                        if (errors['name']) {
                            $('.name-warning').html(`${errors['name']}`)
                            $('.display-error-name').css({
                                'display': 'block'
                            })
                            $('.display-error-name').fadeOut(4000)
                        } else {
                            $('.name-warning').html(``)
                        }
                        if (errors['email']) {
                            $('.email-warning').html(`${errors['email']}`)
                            $('.display-error-email').css({
                                'display': 'block'
                            })
                            $('.display-error-email').fadeOut(4000)
                        } else {
                            $('.email-warning').html(``)
                        }
                        if (errors['password']) {
                            $('.password-warning').html(`${errors['password']}`)
                            $('.display-error-password').css({
                                'display': 'block'
                            })
                            $('.display-error-password').fadeOut(4000)
                        } else {
                            $('.password-warning').html(``)
                        }
                        console.log(errors);

                        // You can display the errors to the user
                    }
                });
            });
        });

    </script>
@endsection
