<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
   <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <title>Vcard2 Theme</title>

    {{--css link--}}
    <link rel="stylesheet" href="{{ asset('css/vcard2.css')}}">

    {{--slick slider--}}
    <link rel="stylesheet" href="{{ asset('css/slider/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slider/css/slick-theme.min.css') }}">


    {{--google Font--}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

</head>
<body>
<div class="container">
    <div class="vcard-two main-content w-100 mx-auto overflow-hidden">
        {{--banner--}}
        <div class="vcard-two__banner w-100 position-relative">
            <img src="{{asset('img/vcard2/vcard2-banner.png')}}" class="img-fluid banner-image position-relative"
                 alt="background"/>
            {{--shape img--}}
            <img src="{{asset('img/vcard2/shape1.png')}}" class="banner-shape position-absolute end-0"
                 alt="shape"/>
        </div>
        {{--Company profile--}}
        <div class="vcard-two__profile position-relative">
            <div class="avatar position-absolute top-0 translate-middle">
                <img src="{{@$user->company_logo ? asset('storage/uploads/users/'.@$user->company_logo) : asset('images/default.png')}}" alt="company-logo" class="rounded-circle"/>
            </div>
        </div>
        {{--company profile details--}}
        <div class="vcard-two__profile-details py-3 px-3">
            <h4 class="vcard-two-heading">{{@$user->company_name}}</h4>
            <!-- <span class="profile-designation">A Full Stack Developer</span> -->
            <!-- <br> -->
            <span class="profile-description d-flex pt-4"> {{@$user->bio ? @$user->bio : ''}}</span>
            <div class="social-icons d-flex pt-4">
            <a href="{{@$user->facebook}}" target="_blank" style="text-decoration:none;"><i class="fab fa-facebook facebook-icon icon me-sm-3 me-2 fa-2x"></i></a>
            <a href="{{@$user->instagram}}" target="_blank" style="text-decoration:none;">   <i class="fab fa-instagram instagram-icon icon mx-sm-3 mx-3 fa-2x"></i></a>
            <a href="{{@$user->linkedin}}" target="_blank" style="text-decoration:none;">   <i class="fab fa-linkedin-in linkedin-icon icon mx-sm-3 mx-3 fa-2x"></i></a>
            <a href="{{@$user->whatsapp}}" target="_blank" style="text-decoration:none;"> <i class="fab fa-whatsapp whatsapp-icon icon mx-sm-3 mx-3 fa-2x"></i></a>
            <a href="{{@$user->twitter}}" target="_blank" style="text-decoration:none;">   <i class="fab fa-twitter twitter-icon icon ms-sm-3 ms-2 fa-2x"></i></a>
            </div>
        </div>
        {{--event--}}
        <div class="vcard-two__event py-3 px-3">
         
            <div class="event-details d-flex">
                <div class="event-image">
                    <img src="{{@$user->photo ? asset('storage/uploads/users/'.@$user->photo) : asset('images/default.png')}}" alt="profile-img" style="width:36px" class=""/>
                </div>
                <span>{{@$user->full_name}}</span>
            </div>
            @if(@$user->email_id)
            <div class="event-details d-flex">
                <div class="event-image">
                    <img src="{{asset('img/vcard2/vcard2-email.png')}}" alt="email" class=""/>
                </div>
                <span>{{@$user->email_id}}</span>
            </div>
            @endif
            @if(@$user->date_of_birth)
            <div class="event-details d-flex">
                <div class="event-image">
                    <img src="{{asset('img/vcard2/vcard2-birthday.png')}}" alt="birthday" class=""/>
                </div>
                <span>{{@$user->date_of_birth ? date('d - M Y', strtotime(@$user->date_of_birth)) : ''}}
                    </span>
            </div>
            @endif
            @if(@$user->mobile_number)
            <div class="event-details d-flex">
                <div class="event-image">
                    <img src="{{asset('img/vcard2/vcard2-phone.png')}}" alt="phone" class=""/>
                </div>
                <span>{{@$user->mobile_number}}</span>
            </div>
            @endif
            @if(@$user->address)
            <div class="event-details d-flex">
                <div class="event-image">
                    <img src="{{asset('img/vcard2/vcard2-location.png')}}" alt="location" class=""/>
                </div>
                <span>{{@$user->address}}</span>
            </div>
            @endif
        </div>
        {{--Achievements--}}
       

        {{--our services--}}
        <!-- <div class="vcard-two__service my-3 py-3 position-relative">
            {{--shape img--}}
            <img src="{{asset('img/vcard2/shape2.png')}}" class="banner-shape-two position-absolute end-0" alt="shape"/>
            <img src="{{asset('img/vcard2/shape3.png')}}" class="banner-shape-three position-absolute start-0" alt="shape"/>
            <h4 class="vcard-two-heading text-center pb-4">Our Services</h4>
            <div class="container">
                <div class="row g-3">
                    <div class="col-sm-6 col-12">
                        <div class="card service-card d-flex align-items-center p-2 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center">
                                <img src="{{asset('img/vcard2/service1.png')}}" alt="Ui/Ux"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-center">UI/UX</h4>
                                <p class="service-paragraph mb-0 text-center">
                                    Landing Page User Flow, Wireframing Prototyping mobile app design
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="card service-card d-flex align-items-center p-2 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center">
                                <img src="{{asset('img/vcard2/service2.png')}}" alt="Icons"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-center">Icons</h4>
                                <p class="service-paragraph mb-0 text-center">
                                    Landing Page User Flow, Wireframing
                                    Prototyping mobile app design
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="card service-card d-flex align-items-center p-2 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center">
                                <img src="{{asset('img/vcard2/service1.png')}}" alt="Ui/Ux"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-center">UI/UX</h4>
                                <p class="service-paragraph mb-0 text-center">
                                    Landing Page User Flow, Wireframing Prototyping mobile app design
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12">
                        <div class="card service-card d-flex align-items-center p-2 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center">
                                <img src="{{asset('img/vcard2/service2.png')}}" alt="Icons"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-center">Icons</h4>
                                <p class="service-paragraph mb-0 text-center">
                                    Landing Page User Flow, Wireframing
                                    Prototyping mobile app design
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->



        {{--achievements--}}
        @if(@$user->achievements)
        <div class="vcard-two__testimonial mt-3 py-3 position-relative px-3">
            <h4 class="vcard-two-heading text-center pb-4">Achievements</h4>
            <div class="container">
                <div class="row g-3 testimonial-slider">
                    <div class="col-12 p-2">
                        <div
                            class="card testimonial-card flex-sm-row flex-column-reverse p-3 border-0 align-items-center w-100">
                            <div class="me-sm-3">
                                <p class="review-message mb-2 text-big-start text-center" style="font-size:16px">
                                   {{@$user->achievements}}
                                </p>
                                
                            </div>
                         
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{--qr code--}}
        <!-- <div class="vcard-two__qr-code py-3 position-relative px-3">
            {{--shape img--}}
            <img src="{{asset('img/vcard2/shape2.png')}}" class="banner-shape-four position-absolute end-0 d-sm-block d-none" alt="shape"/>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="card qr-code-card p-3 border-0">
                            <h4 class="vcard-two-heading text-center pb-4">QR Code</h4>
                            <div class="row">
                                <div class="col-sm-6 col-12 mb-sm-0 mb-4">
                                    <div class="qr-profile d-flex justify-content-center">
                                        <img src="{{asset('img/vcard2/vcard2-profile.png')}}" class="rounded-circle" alt="qr-profile"/>
                                    </div>
                                    <button type="button" class="qr-code-btn text-white mt-4 d-sm-block d-none mx-auto">Download My QR Code</button>
                                </div>
                                <div class="col-sm-6 col-12">
                                    <div class="qr-code-image d-flex justify-content-center">
                                        <img src="{{asset('img/vcard2/vcard2-qr-code.png')}}" alt="qr-profile"/>
                                    </div>
                                    <button type="button" class="qr-code-btn text-white mt-4 d-sm-none d-block mx-auto">
                                        Download My QR Code
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        {{--business hour--}}
        <!-- <div class="vcard-two__business-hour py-4 position-relative">
            <div class="container">
                <div class="row">
                    <div class="col-sm-5 d-sm-block d-none ps-0">
                        <div class="shape-image">
                            <img src="{{asset('img/vcard2/shape5.png')}}" class="img-fluid" alt="business time"/>
                        </div>
                    </div>
                    <div class="col-sm-7 col-12 pe-md-4">
                        <h4 class="vcard-two-heading text-center pb-4">Business Hours</h4>
                        <div class="d-flex justify-content-center time-zone">
                            <span class="me-2">Sunday :</span>
                            <span>08:10 - 20:00</span>
                        </div>
                        <div class="d-flex justify-content-center time-zone">
                            <span class="me-2">Monday :</span>
                            <span>08:10 - 20:00</span>
                        </div>
                        <div class="d-flex justify-content-center time-zone">
                            <span class="me-2">Tuesday :</span>
                            <span>08:10 - 20:00</span>
                        </div>
                        <div class="d-flex justify-content-center time-zone">
                            <span class="me-2">Wednesday :</span>
                            <span>08:10 - 20:00</span>
                        </div>
                        <div class="d-flex justify-content-center time-zone">
                            <span class="me-2">Thursday :</span>
                            <span>08:10 - 20:00</span>
                        </div>
                        <div class="d-flex justify-content-center time-zone">
                            <span class="me-2">Friday :</span>
                            <span>08:10 - 20:00</span>
                        </div>
                        <div class="d-flex justify-content-center time-zone">
                            <span class="me-2">Saturday :</span>
                            <span>08:10 - 20:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
</div>
<script type="text/javascript" src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/front-third-party.js') }}"></script>
<script src="{{ asset('js/slider/js/slick.min.js') }}" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $('.testimonial-slider').slick({
        dots: true,
        infinite: true,
        arrows: false,
        autoplay: true,
        speed: 300,
        slidesToShow: 1,
        slidesToScroll: 1,
    });
</script>

<script>
    $('.product-slider').slick({
        dots: true,
        infinite: true,
        arrows: false,
        speed: 300,
        slidesToShow: 2,
        autoplay: true,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 575,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: true,
                    dots: true
                }
            }
        ]
    });
</script>
<script>
    $("#myID").flatpickr();
</script>

<script>
    $('.gallery-slider').slick({
        dots: true,
        infinite: true,
        arrows: false,
        speed: 300,
        slidesToShow: 2,
        autoplay: true,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 575,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    infinite: true,
                    dots: true
                }
            }
        ]
    });

    $('.blog-slider').slick({
        dots: true,
        infinite: true,
        arrows: false,
        speed: 300,
        slidesToShow: 1,
        autoplay: true,
        slidesToScroll: 1
    });
</script>

<script>
    $(document).ready(function () {
        $('.dropdown1').hover(function () {
            $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeIn(100);
        }, function () {
            $(this).find('.dropdown-menu').stop(true, true).delay(100).fadeOut(100);
        });
    });
</script>
</body>
</html>
