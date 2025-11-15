<!doctype html>
<html lang="en" data-layout="horizontal" data-topbar="light" data-sidebar="light" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

    <head>

        <meta charset="utf-8" />
        <title>Sign In | Society Management System</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Minimal Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- Layout config Js -->
        <script src="{{ asset('backend/assets/js/layout.js') }}"></script>
        <!-- Bootstrap Css -->
        <link href="{{ asset('backend/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- custom Css-->
        <link href="{{ asset('backend/assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

    </head>

    <body>

        <section
            class="auth-page-wrapper py-5 position-relative d-flex align-items-center justify-content-center min-vh-100 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <div class="row g-0">
                                    <div class="col-lg-5">
                                        <div
                                            class="card auth-card bg-primary h-100 border-0 shadow-none p-sm-3 overflow-hidden mb-0">
                                            <div class="card-body p-4 d-flex justify-content-between flex-column">
                                                <div class="auth-image mb-3">
                                                    {{-- <img src="{{ asset('assets/images/logo.png') }}"
                                                        alt="" height="28" /> --}}
                                                    <span class="text-lg text-white">{{ config('app.name') }}</span>
                                                    <img src="{{ asset('backend/assets/images/effect-pattern/auth-effect-2.png') }}"
                                                        alt="" class="auth-effect-2" />
                                                    <img src="{{ asset('backend/assets/images/effect-pattern/auth-effect.png') }}"
                                                        alt="" class="auth-effect" />
                                                    <img src="{{ asset('backend/assets/images/effect-pattern/auth-effect.png') }}"
                                                        alt="" class="auth-effect-3" />
                                                </div>

                                                <div>
                                                    <h3 class="text-white">Start your journey with us.</h3>
                                                    <p class="text-white-75 fs-15">Manage your Home Page About Page ... with ease.</p>
                                                </div>
                                         
                                                <div class="text-center text-white-75">
                                                    <p class="mb-0">&copy;
                                                        <script>
                                                            {{ date('Y') }}
                                                        </script> {{ config('app.name') }}. <br> Crafted
                                                        with
                                                        <i class="mdi mdi-heart text-danger"></i> by Zia Innovation
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-lg-7">
                                        <div class="card mb-0 border-0 shadow-none">
                                            <div class="card-body px-0 p-sm-5 m-lg-4">
                                                <div class="text-center mt-2">
                                                    <h5 class="text-primary fs-20">Welcome Back !</h5>

                                                    <p class="text-muted">Sign in to continue to {{config('app.name')}}.</p>
                                                </div>
                                                <div class="p-2 mt-5">
                                                    <form action="{{ route('login.store') }}" method="POST">

                                                        @csrf

                                                        <div class="mb-3">
                                                            <label for="username" class="form-label">Username</label>
                                                            <input type="text"
                                                                class="form-control @error('email') is-invalid @enderror"
                                                                id="username" name="email"
                                                                placeholder="Enter username"
                                                                value="{{ old('email') }}">
                                                            @error('email')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>

                                                        <div class="mb-3">
                                                            <div class="float-end">
                                                                {{-- <a href="auth-pass-reset-basic.html"  class="text-muted">Forgot password?</a> --}}
                                                            </div>
                                                            <label class="form-label"
                                                                for="password-input">Password</label>
                                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                                <input type="password" name="password"
                                                                    class="form-control pe-5 password-input @error('password') is-invalid @enderror"
                                                                    placeholder="Enter password" id="password-input">
                                                                @error('passw ord')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                                <button
                                                                    class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                                    type="button" id="password-addon"><i
                                                                        class="ri-eye-fill align-middle"></i></button>
                                                            </div>
                                                        </div>

                                                        <div class="form-check">
                                                            {{-- <input class="form-check-input" type="checkbox"  value="" id="auth-remember-check"> --}}
                                                            {{-- <label class="form-check-label"  for="auth-remember-check">Remember me</label> --}}
                                                        </div>

                                                        <div class="mt-4">
                                                            <button class="btn btn-primary w-100" type="submit">Sign
                                                                In</button>
                                                        </div>

                                                    </form>

                                                </div>
                                            </div><!-- end card body -->
                                        </div><!-- end card -->
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>

        <!-- JAVASCRIPT -->
        <script src="{{ asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('backend/assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
        <script src="{{ asset('backend/assets/js/plugins.js') }}"></script>

        <script src="{{ asset('backend/assets/js/pages/password-addon.init.js') }}"></script>

    </body>

</html>
