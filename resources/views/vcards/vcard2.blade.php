<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
   <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    {{--css link--}}
    <link rel="stylesheet" href="{{ asset('css/vcard8.css')}}">

    {{--slick slider--}}
    <link rel="stylesheet" href="{{ asset('css/slider/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slider/css/slick-theme.min.css') }}">
    
    {{--google Font--}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&family=Roboto&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <title>Vcard</title>
</head>
<body>
<div class="container">
    <div class="vcard-eight main-content w-100 mx-auto overflow-hidden">
        
        {{--banner--}}
        <div class="vcard-eight__banner w-100 position-relative">
            <img src="{{asset('img/vcard8/vcard8-banner.png')}}" class="img-fluid banner-image position-relative"
                 alt="banner"/>

        </div>
        {{--profile details--}}
        <div>
        <div class="vcard-eight__profile d-flex align-items-center px-4 flex-sm-row flex-column position-relative">
            <div class="vcard-eight__avatar">
                <img src="{{@$user->company_logo ? asset('storage/uploads/users/'.@$user->company_logo) : asset('images/default.png')}}" class="rounded-circle" alt="company logo"/>
            </div>
            <div class="vcard-eight__position d-flex flex-column mx-4 position-relative">
                <div class="d-flex flex-column">
                    <span class="vcard-eight-heading fw-bold text-white text-sm-start text-center">{{@$user->company_name}}</span>
                   @if(@$user->short_description ) <span class="avatar-designation text-white text-sm-start text-center">{{@$user->short_description }}</span>@endif
                </div>
            </div>
        </div>
        <!-- <div class="d-flex align-items-center mb-5">
            <span class="pt-5 profile-description" > I am a heart surgeon. I have 10 year experience in surgery,I am a heart surgeon. I have 10 year experience in surgery,I am a heart surgeon. I have 10 year experience in surgery,I am a heart surgeon. I have 10 year experience in surgery,I am a heart surgeon. I have 10 year experience in surgery,I am a heart surgeon. I have 10 year experience in surgery</span>
        </div> -->
        </div>
        {{--social media icon--}}
        <div class="vcard-eight__social py-3 px-3 position-relative">
            <div class="social-icons d-flex justify-content-center pt-4">
                @if(@$user->facebook)
                <span class="social-back rounded-circle d-flex justify-content-center align-items-center me-sm-3 me-1">
                    <a href="{{@$user->facebook}}" target="_blank" style="text-decoration:none;"><i class="fab fa-facebook facebook-icon icon fa-2x"></i></a>
                </span>
                @endif
                @if(@$user->instagram)
                <span class="social-back rounded-circle d-flex justify-content-center align-items-center mx-sm-3 mx-1">
                    <a href="{{@$user->instagram}}" target="_blank" style="text-decoration:none;"><i class="fab fa-instagram instagram-icon icon fa-2x"></i></a>
                </span>
                @endif
                @if(@$user->linkedin)
                <span class="social-back rounded-circle d-flex justify-content-center align-items-center mx-sm-3 mx-1">
                    <a href="{{@$user->linkedin}}" target="_blank" style="text-decoration:none;"><i class="fab fa-linkedin-in linkedin-icon icon fa-2x"></i></a>
                </span>
                @endif
                @if(@$user->whatsapp)
                <span class="social-back rounded-circle d-flex justify-content-center align-items-center mx-sm-3 mx-1">
                    <a href="{{@$user->whatsapp}}" target="_blank" style="text-decoration:none;"><i class="fab fa-whatsapp whatsapp-icon icon fa-2x"></i></a>
                </span>
                @endif
                @if(@$user->twitter)
                <span class="social-back rounded-circle d-flex justify-content-center align-items-center ms-sm-3 ms-1">
                    <a href="{{@$user->twitter}}" target="_blank" style="text-decoration:none;"><i class="fab fa-twitter twitter-icon icon fa-2x"></i></a>
                </span>
                @endif
            </div>
        </div>
        {{--event--}}
        <div class="vcard-eight__event py-3 px-sm-4 px-3 mt-2 position-relative">
            <div class="row">
                <div class="col-12">
                  
                    <div class="card event-card p-4">
                        <div style="display: flex; justify-content: center;">
                            <div class="vcard-eight__avatar">
                                <img src="{{@$user->photo ? asset('storage/uploads/users/'.@$user->photo) : asset('images/default.png')}}" class="rounded-circle" alt="company logo"/>
                            </div>
                        </div>
                        <div> <h5 class="text-center mb-0 text-white">{{@$user->full_name}}</h5></div>
                        <div class="row g-4">
                            @if(@$user->email_id)
                            <div class="col-sm-6 col-12">
                                <div class="event-icon rounded-circle d-flex justify-content-center align-items-center mx-auto mb-2">
                                    <img src="{{asset('img/vcard8/vcard8-email.png')}}" alt="email"/>
                                </div>
                                <div class="event-details">
                                    <span class="text-white text-center d-block mb-1">E-mail address</span>
                                    <h5 class="text-center mb-0 text-white">{{@$user->email_id}}</h5>
                                </div>
                            </div>
                            @endif
                            @if(@$user->mobile_number)
                            <div class="col-sm-6 col-12">
                                <div class="event-icon rounded-circle d-flex justify-content-center align-items-center mx-auto mb-2">
                                    <img src="{{asset('img/vcard8/vcard8-phone.png')}}" alt="mobile"/>
                                </div>
                                <div class="event-details">
                                    <span class="text-white text-center d-block mb-1">Mobile Number</span>
                                    <h5 class="text-center mb-0 text-white">{{@$user->mobile_number}}</h5>
                                </div>
                            </div>
                            @endif
                            @if(@$user->date_of_birth)
                            <div class="col-sm-6 col-12">
                                <div class="event-icon rounded-circle d-flex justify-content-center align-items-center mx-auto mb-2">
                                    <img src="{{asset('img/vcard8/vcard8-birthday.png')}}" alt="birthday"/>
                                </div>
                                <div class="event-details">
                                    <span class="text-white text-center d-block mb-1">Date of Birth</span>
                                    <h5 class="text-center mb-0 text-white">{{date('d M Y', strtotime(@$user->date_of_birth))}}</h5>
                                </div>
                            </div>
                            @endif
                            @if(@$user->date_of_birth)
                            <div class="col-sm-6 col-12">
                                <div class="event-icon rounded-circle d-flex justify-content-center align-items-center mx-auto mb-2">
                                    <img src="{{asset('img/vcard8/vcard8-location.png')}}" alt="location"/>
                                </div>
                                <div class="event-details">
                                    <span class="text-white text-center d-block mb-1">Location</span>
                                    <h5 class="text-center mb-0 text-white">{{@$user->address}}</h5>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{--our services--}}
        <!-- <div class="vcard-eight__service py-4 position-relative px-sm-4 px-3">
            <div class="container">
                <h4 class="vcard-eight-heading heading-line position-relative text-center d-block mx-auto pb-3">Our Services</h4>
                <div class="row mt-3 service-bg bg-white">
                    <div class="col-sm-6 col-12 p-3">
                        <div class="card service-card px-3 py-0 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center rounded-circle">
                                <img src="{{asset('img/vcard3/vcard3-service1.png')}}" alt="UI/UX"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-sm-start text-center">UI/UX Design</h4>
                                <p class="service-paragraph mb-0 text-sm-start text-center">
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 p-3">
                        <div class="card service-card px-3 py-0 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center rounded-circle">
                                <img src="{{asset('img/vcard3/vcard3-service1.png')}}" alt="UI/UX"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-sm-start text-center">UI/UX Design</h4>
                                <p class="service-paragraph mb-0 text-sm-start text-center">
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 p-3">
                        <div class="card service-card px-3 py-0 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center rounded-circle">
                                <img src="{{asset('img/vcard3/vcard3-service1.png')}}" alt="UI/UX"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-sm-start text-center">UI/UX Design</h4>
                                <p class="service-paragraph mb-0 text-sm-start text-center">
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-12 p-3">
                        <div class="card service-card px-3 py-0 h-100 border-0">
                            <div class="service-image d-flex justify-content-center align-items-center rounded-circle">
                                <img src="{{asset('img/vcard3/vcard3-service1.png')}}" alt="UI/UX"/>
                            </div>
                            <div class="service-details mt-3">
                                <h4 class="service-title text-sm-start text-center">UI/UX Design</h4>
                                <p class="service-paragraph mb-0 text-sm-start text-center">
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                    In every trip includes insurance.
                                    So don’t worry, we’ll cover it!
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

     
        {{--Achievements--}}
       @if( @$user->achievements)
        <div class="vcard-eight__testimonial py-4 position-relative px-sm-4 px-3">
            <h4 class="vcard-eight-heading heading-line position-relative text-center d-block mx-auto pb-3">
            Achievements</h4>
            <div class="row g-3 testimonial-slider testimonial-slider-demo mt-2">
                <div class="col-12">
                    <div class="card testimonial-card p-3 border-0 w-100">
                        <p class="review-message text-center mt-2 mx-auto" style="font-size:16px">
                           {{@$user->achievements}}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif
      
        {{--qr code--}}
        <!-- <div class="vcard-eight__qr-code py-4 position-relative px-sm-4 px-3">
            <h4 class="vcard-eight-heading heading-line position-relative text-center d-block mx-auto pb-3">QR Code</h4>
            <div class="card qr-code-card justify-content-center align-items-center px-sm-3 px-4 pt-5 pb-4 position-relative w-100 mx-auto">
                <div class="qr-profile mb-3 d-flex justify-content-center position-absolute top-0">
                    <img src="{{asset('img/vcard3/testimonial-profile.png')}}" alt="qr profile"
                         class="rounded-circle"/>
                </div>
                <div class="mt-3 qr-code-scanner mx-md-4 mx-2 p-2 bg-white">
                    <img src="{{asset('img/vcard3/vcard3-qr-code.png')}}" alt="qr profile"/>
                </div>
                <div class="mx-2">
                    <button type="button" class="qr-code-btn text-white mt-4 mx-auto">Download My QR Code</button>
                </div>
            </div>
        </div> -->
    </div>
</div>
<script type="text/javascript" src="{{ asset('js/jquery.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/front-third-party.js') }}"></script>
<script src="{{ asset('js/slick.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/slider/js/slick.min.js') }}" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $('.testimonial-slider').slick({
        dots: true,
        infinite: true,
        arrows: true,
        autoplay: true,
        speed: 300,
        slidesToShow: 1,
        slidesToScroll: 1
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
    $("#myID").flatpickr();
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
