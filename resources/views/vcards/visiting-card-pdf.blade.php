<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
    <!-- Required meta tags -->
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    {{-- <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet"> --}}

    <title>Vcard New</title>
    <link rel="stylesheet" href="{{ asset('css/vcard5.css') }}">
    <style>
        .px-sm-5 {
            padding-right: 3rem !important;
            padding-left: 3rem !important;
        }

        .container {
            max-width: 720px;
            padding-right: var(--bs-gutter-x, .75rem);
            padding-left: var(--bs-gutter-x, .75rem);
            margin-right: auto;
            margin-left: auto;
        }

        .row {
            margin-right: -15px;
            margin-left: -15px;
        }

        .col-xs-1,
        .col-sm-1,
        .col-md-1,
        .col-lg-1,
        .col-xs-2,
        .col-sm-2,
        .col-md-2,
        .col-lg-2,
        .col-xs-3,
        .col-sm-3,
        .col-md-3,
        .col-lg-3,
        .col-xs-4,
        .col-sm-4,
        .col-md-4,
        .col-lg-4,
        .col-xs-5,
        .col-sm-5,
        .col-md-5,
        .col-lg-5,
        .col-xs-6,
        .col-sm-6,
        .col-md-6,
        .col-lg-6,
        .col-xs-7,
        .col-sm-7,
        .col-md-7,
        .col-lg-7,
        .col-xs-8,
        .col-sm-8,
        .col-md-8,
        .col-lg-8,
        .col-xs-9,
        .col-sm-9,
        .col-md-9,
        .col-lg-9,
        .col-xs-10,
        .col-sm-10,
        .col-md-10,
        .col-lg-10,
        .col-xs-11,
        .col-sm-11,
        .col-md-11,
        .col-lg-11,
        .col-xs-12,
        .col-sm-12,
        .col-md-12,
        .col-lg-12 {
            position: relative;
            min-height: 1px;
            padding-right: 15px;
            padding-left: 15px;
        }

        .col-lg-12 {
            width: 100%;
        }

        .text-center {
            text-align: center;
        }

        .pb-4 {
            padding-bottom: 1.5rem !important;
        }

        .mb-4 {
            margin-bottom: 1.5rem !important;
        }
        .mt-4 {
            margin-top: 1.5rem !important;
        }

        .mb-2 {
            margin-bottom: 0.5rem !important;
        }

        .pe-2 {
            padding-right: 0.5rem !important;
        }

        .me-4 {
            margin-right: 1.5rem !important;
        }

        .pb-3 {
            padding-bottom: 1rem !important;
        }

        .mt-3 {
            margin-top: 1rem !important;
        }

        .w-50 {
            width: 50% !important;
        }

        .w-100 {
            width: 100% !important;
        }

        .rounded-circle {
    border-radius: 50%!important;
}
    </style>
</head>

<body style="background:  #c9f1ff;">

    <div class="container-fluid main-section">
        <div class="row d-flex justify-content-center">
            <div class="p-0"
                style="width:100% !important;overflow:hidden;background:linear-gradient(270deg, #c9f1ff, #dbd9e9);">
                <div class="head-img position-relative" style="position: relative!important;">
                    <img src="{{ asset('img/vcardnew-bg.png') }}"
                        style=" height: 100px;
                -o-object-fit: cover;
                object-fit: cover;
                width: 100%"
                        height="400px" class="img-fluid" />
                </div>
                <div style=" z-index:999999;">
                    <div class="profile-img"
                        style="
                align-items: end;
                display:flex;
                left: 0;
                padding: 20px 50px;
                position: relative;
                height:150px;
                top: -50px;
                margin-right:50px;
                width: 100%">
                        <div style="width:150px;float:left">
                            <img src="{{ @$user->photo ? asset('storage/uploads/users/' . @$user->photo) : asset('images/default.png') }}"
                                width="150px" class="pro-img me-sm-4 rounded-circle mb-4"
                                style=" border: 5px solid #fff;
                         height: 150px;
                         max-height: 150px;
                         min-width: 150px;
                         -o-object-fit: cover;
                         object-fit: cover;
                         margin-right: 1.5rem!important;
                         width: 150px">
                        </div>
                        <div class="px-sm-5"
                            style="width:500px;float:right;margin-top:50px;
                    margin-bottom:50px;height:100px;text-align:right;margin-left:100px;padding-right:100px;
                    margin-right:50px;
                    ">
                            <h3 class="" style="color: #2d1863;
                        font-size: 28px">
                                {{ @$user->company_name ? @$user->company_name : '' }}</h3>
                            <p class="" style="color: #806eaf;
                        font-size: 20px">
                                {{ @$user->short_description ? @$user->short_description : '12312321312' }}</p>
                            @if (@$user->bio)
                                <div>
                                    <span
                                        style="color: #2d1863;
                             font-size: 17px;
                             margin-top: -50px;
                            ">
                                        {{ @$user->bio ? @$user->bio : '' }}</span>
                                </div>
                                <br>
                                @endif
                        </div>
                    </div>
                </div>

                <hr style="border-top: 0px;margin-bottom:20px">
               
                @if (@$user->facebook || @$user->instagram || @$user->linkedin || @$user->whatsapp || @$user->twitter)
                    <div class="container">
                        <div class="social-section pb-4 mt-4 px-sm-5 p-2">
                            <div class="social-icon"
                                style="background: #fff;border-radius: 10px;padding: 10px;text-align:center;">
                                @if (@$user->facebook)
                                    <a href="{{ @$user->facebook }}" target="_blank"
                                        style="text-decoration:none;disply:inline-block;height:35px;width:35px;display:inline-block;text-align:center;margin-right:35px; margin-left:35px;margin-top:10px;">
                                        <span style="disply:inline-block;margin:auto;">
                                            <img class="facebook-icon" src="{{ asset('img/fb.png') }}" class="me-4"
                                                style="width:40px;">
                                        </span>
                                    </a>
                                @endif
                                @if (@$user->instagram)
                                    <a href="{{ @$user->instagram }}" target="_blank"
                                        style="text-decoration:none;disply:inline-block;height:35px;width:35px;display:inline-block;text-align:center;margin-right:35px; margin-left:35px;margin-top:10px;">
                                        <span style="disply:inline-block;margin:auto;">
                                            <img src="{{ asset('img/insta.png') }}" class="me-4"
                                                style="width:40px;margin:auto;">
                                        </span>
                                    </a>
                                @endif
                                @if (@$user->linkedin)
                                    <a href="{{ @$user->linkedin }}" target="_blank"
                                        style="text-decoration:none;disply:inline-block;height:35px;width:35px;display:inline-block;text-align:center;margin-right:35px; margin-left:35px;margin-top:10px;">
                                        <span style="disply:inline-block;margin:auto;">
                                            <img src="{{ asset('img/linkedin.png') }}" class="me-4"
                                                style="width:40px;">
                                        </span>
                                    </a>
                                @endif
                                @if (@$user->whatsapp)
                                    <a href="{{ @$user->whatsapp }}" target="_blank"
                                        style="text-decoration:none;disply:inline-block;height:35px;width:35px;display:inline-block;text-align:center;margin-right:35px; margin-left:35px;margin-top:10px;">
                                        <span style="disply:inline-block;margin:auto;">
                                            <img src="{{ asset('img/whatsapp.png') }}" class="me-4"
                                                style="width:40px;">
                                        </span>
                                    </a>
                                @endif
                                @if (@$user->twitter)
                                    <a href="{{ @$user->twitter }}" target="_blank"
                                        style="text-decoration:none;disply:inline-block;height:35px;width:35px;display:inline-block;text-align:center;margin-right:35px; margin-left:35px;margin-top:10px;">
                                        <span style="disply:inline-block;margin:auto;">
                                            <img src="{{ asset('img/twitter.png') }}" class="me-4"
                                                style="width:40px;">
                                        </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                {{-- about-section --}}
                <div class="container">
                    <div class="about-section mb-4 px-sm-5">

                        <div class="row">
                            <table class="w-100">
                                <tr>
                                    <td class="w-50 pe-2">
                                        <div class="w-100 pb-3" >
                                            <div class="about-details"
                                                style="background: #fff;
                            border-radius: 10px;
                            padding: 15px;
                            text-align: center;">
                                                <img src="{{ asset('img/profile-icon.png') }}" style="width:44px;"
                                                    class="mb-2" />
                                                <p class="about-title mb-0">{{ @$user->full_name }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="w-50 ps-2">
                                        <div class="pb-3 w-100">
                                            <div class="about-details"
                                                style="background: #fff;
                            border-radius: 10px;
                            padding: 15px;
                            text-align: center;">
                            <a href="mailto:{{ @$user->email_id }}">
                                                <img src="{{ asset('img/aboutemail.png') }}" class="mb-2" />
                                                <p class="about-title mb-0">{{ @$user->email_id }}</p>
                                            </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-50 pe-2">
                                        <div class="pb-3 w-100">
                                            <div class="about-details"
                                                style="background: #fff;
                            border-radius: 10px;
                            padding: 15px;
                            text-align: center;">
                             <a href="tel:{{@$user->mobile_number}}">
                                                <img src="{{ asset('img/aboutcall.png') }}" class="mb-2" />
                                                <p class="about-title mb-0">{{ @$user->mobile_number }}</p>
                             </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="w-50 ps-2">
                                        <div class="pb-3 w-100">
                                            <div class="about-details"
                                                style="background: #fff;
                            border-radius: 10px;
                           
                            padding: 15px;
                         
                            text-align: center;">
                                                <img src="{{ asset('img/aboutlocation.png') }}" class="mb-2" />
                                                <p class="about-title mb-0">{{ @$user->address }}</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>


                @if (@$user->achievements)
                    <div class="container">
                        <div class="main-our-service mb-4 mt-2 px-sm-5">
                            <div class="service-header-title">
                                <h2 class="mb-4">Achievements</h2>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="service-info d-flex align-items-center"
                                        style="background: #fff;
                                    border-radius: 10px;
                                    padding: 15px;
                                    text-align: center;">
                                        <div>
                                            <p class="mb-0 service-title">{{ @$user->achievements }}</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

</body>

</html>
