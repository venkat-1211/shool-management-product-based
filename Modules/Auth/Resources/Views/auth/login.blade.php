@extends('auth::auth.layouts.master')

@section('title', 'Login')

@push('style')
    <style>
        /* --- Modern Rounded Nav Tabs --- */
        .nav-tabs {
            border: none;
            display: flex;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 6px;
            width: fit-content;
            margin: 30px auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .nav-tabs .nav-item {
            flex: 1;
            margin: 0 3px;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            padding: 10px 30px;
            background: transparent;
            position: relative;
            letter-spacing: 0.5px;
        }

        .nav-tabs .nav-link:hover {
            color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, #4e54c8, #8f94fb);
            box-shadow: 0 3px 10px rgba(78, 84, 200, 0.3);
            font-weight: 700;
        }

        /* Small screen responsiveness */
        @media (max-width: 768px) {
            .nav-tabs {
                width: 100%;
                border-radius: 20px;
            }

            .nav-tabs .nav-link {
                padding: 8px 12px;
                font-size: 14px;
            }
        }
    </style> 
@endpush

@section('content')
    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="cover-tab" data-bs-toggle="tab" href="#cover-login" role="tab">Cover</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="illustration-tab" data-bs-toggle="tab" href="#illustration-login" role="tab">Illustration</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="basic-tab" data-bs-toggle="tab" href="#basic-login" role="tab">Basic</a>
        </li>
    </ul>


    <!-- Tabs Content -->
    <div class="tab-content">

        <!-- Cover -->
        <div class="tab-pane fade show active" id="cover-login" role="tabpanel" aria-labelledby="cover-tab">
            <div class="container-fuild">
                <div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="login-background position-relative d-lg-flex align-items-center justify-content-center d-lg-block d-none flex-wrap vh-100 overflowy-auto">
                                <div>
                                    <img src="assets/img/authentication/authentication-02.jpg" alt="Img">
                                </div>
                                <div class="authen-overlay-item  w-100 p-4">
                                    <h4 class="text-white mb-3">What's New on Preskool !!!</h4>
                                    <div class="d-flex align-items-center flex-row mb-3 justify-content-between p-3 br-5 gap-3 card">
                                        <div>
                                            <h6>Summer Vacation Holiday Homework</h6>
                                            <p class="mb-0 text-truncate">The school will remain closed from April 20th to June...</p>
                                        </div>
                                        <a href="javascript:void(0);"><i class="ti ti-chevrons-right"></i></a>
                                    </div>
                                    <div class="d-flex align-items-center flex-row mb-3 justify-content-between p-3 br-5 gap-3 card">
                                        <div>
                                            <h6>New Academic Session Admission Start(2024-25)</h6>
                                            <p class="mb-0 text-truncate">An academic term is a portion of an academic year, the time ....
                                            </p>
                                        </div>
                                        <a href="javascript:void(0);"><i class="ti ti-chevrons-right"></i></a>
                                    </div>
                                    <div class="d-flex align-items-center flex-row mb-3 justify-content-between p-3 br-5 gap-3 card">
                                        <div>
                                            <h6>Date sheet Final Exam Nursery to Sr.Kg</h6>
                                            <p class="mb-0 text-truncate">Dear Parents, As the final examination for the session 2024-25 is ...</p>
                                        </div>
                                        <a href="javascript:void(0);"><i class="ti ti-chevrons-right"></i></a>
                                    </div>
                                    <div class="d-flex align-items-center flex-row mb-3 justify-content-between p-3 br-5 gap-3 card">
                                        <div>
                                            <h6>Annual Day Function</h6>
                                            <p class="mb-0 text-truncate">Annual functions provide a platform for students to showcase their...
                                            </p>
                                        </div>
                                        <a href="javascript:void(0);"><i class="ti ti-chevrons-right"></i></a>
                                    </div>
                                    <div class="d-flex align-items-center flex-row mb-0 justify-content-between p-3 br-5 gap-3 card">
                                        <div>
                                            <h6>Summer Vacation Holiday Homework</h6>
                                            <p class="mb-0 text-truncate">The school will remain closed from April 20th to June 15th for summer...
                                            </p>
                                        </div>
                                        <a href="javascript:void(0);"><i class="ti ti-chevrons-right"></i></a>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12">
                            <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap ">
                                <div class="col-md-8 mx-auto p-4">
                                    <form action="{{ route('login.post') }}" method="POST">
                                        @csrf
                                        <div>
                                            <div class=" mx-auto mb-5 text-center">
                                                <img src="assets/img/authentication/authentication-logo.svg" class="img-fluid" alt="Logo">
                                            </div>
                                            <div class="card">
                                                <div class="card-body p-4">
                                                    <div class=" mb-4">
                                                        <h2 class="mb-2">Welcome</h2>
                                                        <p class="mb-0">Please enter your details to sign in</p>
                                                    </div>
                                                    <div class="mt-4">
                                                        <div class="d-flex align-items-center justify-content-center flex-wrap">
                                                            <div class="text-center me-2 flex-fill">
                                                                <a href="javascript:void(0);" class="bg-primary br-10 p-2 btn btn-primary  d-flex align-items-center justify-content-center">
                                                                    <img class="img-fluid m-1"
                                                                        src="assets/img/icons/facebook-logo.svg"
                                                                        alt="Facebook">
                                                                </a>
                                                            </div>
                                                            <div class="text-center me-2 flex-fill">
                                                                <a href="javascript:void(0);" class=" br-10 p-2 btn btn-outline-light  d-flex align-items-center justify-content-center">
                                                                    <img class="img-fluid  m-1"
                                                                        src="assets/img/icons/google-logo.svg"
                                                                        alt="Facebook">
                                                                </a>
                                                            </div>
                                                            <div class="text-center flex-fill">
                                                                <a href="javascript:void(0);" class="bg-dark br-10 p-2 btn btn-dark d-flex align-items-center justify-content-center">
                                                                    <img class="img-fluid  m-1"
                                                                        src="assets/img/icons/apple-logo.svg" alt="Apple">
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="login-or">
                                                        <span class="span-or">Or</span>
                                                    </div>
                                                    @include('auth::auth.layouts.errors')
                                                    <div class="mb-3 ">
                                                        <label class="form-label">Email Address</label>
                                                        <div class="input-icon mb-3 position-relative">
                                                            <span class="input-icon-addon">
                                                                <i class="ti ti-mail"></i>
                                                            </span>
                                                            <input type="text" value="{{ old('email') }}" name="email" class="form-control @error('email') is-invalid @enderror">
                                                            @error('email')
                                                                <div class="invalid-feedback">{{ $message }}</div> 
                                                            @enderror
                                                        </div>
                                                        <label class="form-label">Password</label>
                                                        <div class="pass-group">
                                                            <input type="password" name="password" class="pass-input form-control @error('password') is-invalid @enderror">
                                                            <span class="ti toggle-password ti-eye-off"></span>
                                                            @error('password')
                                                                <div class="invalid-feedback">{{ $message }}</div> 
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="form-wrap form-wrap-checkbox mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="form-check form-check-md mb-0">
                                                                <input class="form-check-input mt-0" type="checkbox">
                                                            </div>
                                                            <p class="ms-1 mb-0 ">Remember Me</p>
                                                        </div>
                                                        <div class="text-end ">
                                                            <a href="forgot-password.html" class="link-danger">Forgot
                                                                Password?</a>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                                    </div>
                                                </div>
                                            </div>
                                            @include('auth::auth.layouts.footer')
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Illustration -->
        <div class="tab-pane fade" id="illustration-login" role="tabpanel" aria-labelledby="illustration-tab">
            <div class="container-fuild">
                <div class="login-wrapper w-100 overflow-hidden position-relative flex-wrap d-block vh-100">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="d-lg-flex align-items-center justify-content-center bg-light-300 d-lg-block d-none flex-wrap vh-100 overflowy-auto bg-01">
                                <div>
                                    <img src="assets/img/authentication/authentication-06.svg" alt="Img">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12">
                            <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap ">
                                <div class="col-md-8 mx-auto p-4">
                                    <form action="{{ route('login.post') }}" method="POST">
                                        @csrf
                                        <div>
                                            <div class=" mx-auto mb-5 text-center">
                                                <img src="assets/img/authentication/authentication-logo.svg" class="img-fluid" alt="Logo">
                                            </div>
                                            <div class="card">
                                                <div class="card-body p-4">
                                                    <div class=" mb-4">
                                                        <h2 class="mb-2">Welcome</h2>
                                                        <p class="mb-0">Please enter your details to sign in</p>
                                                    </div>
                                                    <div class="mt-4">
                                                        <div class="d-flex align-items-center justify-content-center flex-wrap">
                                                            <div class="text-center me-2 flex-fill">
                                                                <a href="javascript:void(0);" class="bg-primary br-10 p-2 btn btn-primary  d-flex align-items-center justify-content-center">
                                                                    <img class="img-fluid m-1"
                                                                        src="assets/img/icons/facebook-logo.svg"
                                                                        alt="Facebook">
                                                                </a>
                                                            </div>
                                                            <div class="text-center me-2 flex-fill">
                                                                <a href="javascript:void(0);" class=" br-10 p-2 btn btn-outline-light  d-flex align-items-center justify-content-center">
                                                                    <img class="img-fluid  m-1"
                                                                        src="assets/img/icons/google-logo.svg"
                                                                        alt="Facebook">
                                                                </a>
                                                            </div>
                                                            <div class="text-center flex-fill">
                                                                <a href="javascript:void(0);" class="bg-dark br-10 p-2 btn btn-dark d-flex align-items-center justify-content-center">
                                                                    <img class="img-fluid  m-1"
                                                                        src="assets/img/icons/apple-logo.svg" alt="Apple">
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="login-or">
                                                        <span class="span-or">Or</span>
                                                    </div>
                                                    @include('auth::auth.layouts.errors')
                                                    <div class="mb-3 ">
                                                        <label class="form-label">Email Address</label>
                                                        <div class="input-icon mb-3 position-relative">
                                                            <span class="input-icon-addon">
                                                                <i class="ti ti-mail"></i>
                                                            </span>
                                                            <input type="text" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" name="email">
                                                            @error('email')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <label class="form-label">Password</label>
                                                        <div class="pass-group">
                                                            <input type="password" class="pass-input form-control @error('password') is-invalid @enderror" name="password">
                                                            <span class="ti toggle-password ti-eye-off"></span>
                                                            @error('password')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="form-wrap form-wrap-checkbox mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="form-check form-check-md mb-0">
                                                                <input class="form-check-input mt-0" type="checkbox">
                                                            </div>
                                                            <p class="ms-1 mb-0 ">Remember Me</p>
                                                        </div>
                                                        <div class="text-end ">
                                                            <a href="forgot-password.html" class="link-danger">Forgot
                                                                Password?</a>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                                    </div>
                                                </div>
                                            </div>
                                            @include('auth::auth.layouts.footer')
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>

        <!-- Basic -->
        <div class="tab-pane fade" id="basic-login" role="tabpanel" aria-labelledby="basic-tab">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-5 mx-auto">
                        <form action="{{ url()->current() }}" method="POST">
                            @csrf
                            <div class="d-flex flex-column justify-content-between vh-100">
                                <div class=" mx-auto p-4 text-center">
                                    <img src="assets/img/authentication/authentication-logo.svg" class="img-fluid" alt="Logo">
                                </div>
                                <div class="card">
                                    <div class="card-body p-4">
                                        <div class=" mb-4">
                                            <h2 class="mb-2">Welcome</h2>
                                            <p class="mb-0">Please enter your details to sign in</p>
                                        </div>
                                        <div class="mt-4">
                                            <div class="d-flex align-items-center justify-content-center flex-wrap">
                                                <div class="text-center me-2 flex-fill">
                                                    <a href="javascript:void(0);" class="bg-primary br-10 p-2 btn btn-primary  d-flex align-items-center justify-content-center">
                                                        <img class="img-fluid m-1"
                                                            src="assets/img/icons/facebook-logo.svg"
                                                            alt="Facebook">
                                                    </a>
                                                </div>
                                                <div class="text-center me-2 flex-fill">
                                                    <a href="javascript:void(0);" class=" br-10 p-2 btn btn-outline-light  d-flex align-items-center justify-content-center">
                                                        <img class="img-fluid  m-1"
                                                            src="assets/img/icons/google-logo.svg"
                                                            alt="Facebook">
                                                    </a>
                                                </div>
                                                <div class="text-center flex-fill">
                                                    <a href="javascript:void(0);" class="bg-dark br-10 p-2 btn btn-dark d-flex align-items-center justify-content-center">
                                                        <img class="img-fluid  m-1"
                                                            src="assets/img/icons/apple-logo.svg" alt="Apple">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="login-or">
                                            <span class="span-or">Or</span>
                                        </div>
                                        @include('auth::auth.layouts.errors')
                                        <div class="mb-3 ">
                                            <label class="form-label">Email Address</label>
                                            <div class="input-icon mb-3 position-relative">
                                                <span class="input-icon-addon">
                                                    <i class="ti ti-mail"></i>
                                                </span>
                                                <input type="text" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" name="email">
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <label class="form-label">Password</label>
                                            <div class="pass-group">
                                                <input type="password" class="pass-input form-control @error('password') is-invalid @enderror" name="password">
                                                <span class="ti toggle-password ti-eye-off"></span>
                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-wrap form-wrap-checkbox mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="form-check form-check-md mb-0">
                                                    <input class="form-check-input mt-0" type="checkbox">
                                                </div>
                                                <p class="ms-1 mb-0 ">Remember Me</p>
                                            </div>
                                            <div class="text-end ">
                                                <a href="forgot-password.html" class="link-danger">Forgot
                                                    Password?</a>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                        </div>
                                    </div>
                                </div>
                                @include('auth::auth.layouts.footer')
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
@endsection

    