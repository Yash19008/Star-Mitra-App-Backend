@extends('admin.master')

@section('title', $title)

@section('body')
    <!--Login Page Starts-->
    <section id="login" class="auth-height">
        <div class="row full-height-vh m-0">
            <div class="col-12 d-flex align-items-center justify-content-center">
                <div class="card overflow-hidden">
                    <div class="card-content">
                        <div class="card-body auth-img">
                            <div class="row m-0">
                                <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center auth-img-bg p-3">
                                    <img src="{{asset('adminlte/img/gallery/login.png')}}" alt="" class="img-fluid" width="300" height="230">
                                </div>
                                <div class="col-lg-6 col-12 px-4 py-3">
                                    <h4 class="mb-2 card-title">SignUp</h4>
                                    @include('admin.include.notification')
                                    <form action="{{ route('signup_admin.otp_verify') }}" method="post" id="admin_signup_form">
                                    @csrf
                                        <p>Please Enter OTP below.</p>
                                        <div class="form-group mb-3">
                                            <input type="text"  name="mobile_otp" id="mobile_otp" class="form-control" placeholder="Enter OTP">
                                        </div>
                                        <div class="d-flex justify-content-between flex-sm-row flex-column">
                                            <button type="submit" class="btn btn-primary">SignUp</button>
                                        </div>
                                        <hr>
                                        <input type="hidden" value="{{$mobile}}" id="mobile" name="mobile">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Login Page Ends-->
@stop