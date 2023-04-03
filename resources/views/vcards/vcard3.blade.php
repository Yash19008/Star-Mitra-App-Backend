<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <title>Vcard New</title>

    {{--css link--}}
    <link rel="stylesheet" href="{{ asset('css/vcard5.css')}}">

    {{--slick slider--}}
    <link rel="stylesheet" href="{{ asset('css/slider/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slider/css/slick-theme.min.css') }}">


    {{--google font--}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
            href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500&family=PT+Sans:wght@700&family=Poppins:wght@600&family=Roboto&display=swap"
            rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

</head>
<body>

<div class="container main-section">
    <div class="row d-flex justify-content-center">
        <div class="main-bg p-0">
            <div class="head-img position-relative">
                <img src="{{asset('img/vcardnew-bg.png')}}" height="400px" class="img-fluid"/>
            </div>
            <div class="mb-5">
                <div class="profile-img">
                    <img src="{{@$user->photo ? asset('storage/uploads/users/'.@$user->photo) : asset('images/default.png')}}" width="150px"
                         class="pro-img me-sm-4 rounded-circle mb-4"/>
                    <div>
                        <h3 class="big-title">{{@$user->company_name ? @$user->company_name : ''}}</h3>
                        <p class="small-title">{{@$user->short_description ? @$user->short_description : ''}}</p>
                    </div>

                </div>
                @if(@$user->bio)
                <div class="d-flex align-items-center ">
                    <span class="pt-2 px-2 profile-description"> {{@$user->bio ? @$user->bio : ''}}</span>
                </div>
                <br>
                @endif
            </div>
            {{--social-icon--}}
            @if(@$user->facebook || @$user->instagram || @$user->linkedin || @$user->whatsapp || @$user->twitter)
            <div class="container">
                <div class="social-section pb-4 px-sm-5">
                    <div class="social-icon">
                    @if(@$user->facebook)
                    <a href="{{@$user->facebook}}" target="_blank" style="text-decoration:none;"><i class="fab fa-facebook pro-icon facebook-icon me-4"></i></a>
                    @endif
                    @if(@$user->instagram)
                    <a href="{{@$user->instagram}}" target="_blank" style="text-decoration:none;">    <i class="fab fa-instagram me-4 pro-icon instagram-icon"></i></a>
                    @endif
                    @if(@$user->linkedin)
                    <a href="{{@$user->linkedin}}" target="_blank" style="text-decoration:none;">   <i class="fab fa-linkedin-in me-4 pro-icon linkedin-icon"></i></a>
                    @endif
                    @if(@$user->whatsapp)
                    <a href="{{@$user->whatsapp}}" target="_blank" style="text-decoration:none;">    <i class="fab fa-whatsapp me-4 pro-icon whatsapp-icon"></i></a>
                    @endif
                    @if(@$user->twitter)
                    <a href="{{@$user->twitter}}" target="_blank" style="text-decoration:none;">   <i class="fab fa-twitter pro-icon twitter-icon"></i></a>
                    @endif
                    </div>
                </div>
            </div>
            @endif

            {{--about-section--}}
            <div class="container">
                <div class="about-section mb-4">
                <div class="col-sm-12 pb-4">
                            <div class="about-details">
                                <img src="{{asset('img/profile-icon.png')}}" style="width:44px;" class="mb-2"/>
                                <p class="about-title mb-0">{{@$user->full_name}}</p>
                            </div>
                        </div>
                    <div class="row">
                        
                        <div class="col-sm-6 pb-4">
                            <div class="about-details">
                                <img src="{{asset('img/aboutemail.png')}}" class="mb-2"/>
                                <p class="about-title mb-0">{{@$user->email_id}}</p>
                            </div>
                        </div>
                        <div class="col-sm-6 pb-4">
                            <div class="about-details">
                                <img src="{{asset('img/aboutcake.png')}}" class="mb-2"/>
                                <p class="about-title mb-0">{{date('d M Y', strtotime(@$user->date_of_birth))}}</p>
                                <!-- 30 October 1997 -->
                            </div>
                        </div>
                        <div class="col-sm-6 pb-4">
                            <div class="about-details">
                                <img src="{{asset('img/aboutcall.png')}}" class="mb-2"/>
                                <p class="about-title mb-0">{{@$user->mobile_number}}</p>
                            </div>
                        </div>
                        <div class="col-sm-6 pb-4">
                            <div class="about-details">
                                <img src="{{asset('img/aboutlocation.png')}}" class="mb-2"/>
                                <p class="about-title mb-0">{{@$user->address}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{--Our service--}}

            <!-- <div class="container">
                <div class="main-our-service mb-4">
                    <div class="service-header-title">
                        <h2 class="mb-4">Our Services</h2>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="service-info d-flex align-items-center">
                                <div class="service-img me-3 rounded-circle">
                                    <img src="{{asset('img/s1.png')}}"/>
                                </div>
                                <div>
                                    <span class="service-heading">Web Design</span>
                                    <p class="mb-0 service-title">There are many variations of passages of Lorem Ipsum
                                        available,
                                        but the majority have suffered alteration in some form</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <div class="service-info d-flex align-items-center">
                                <div class="service-img me-3 rounded-circle">
                                    <img src="{{asset('img/s2.png')}}"/>
                                </div>
                                <div>
                                    <span class="service-heading">UI & UX Design</span>
                                    <p class="mb-0 service-title">There are many variations of passages of Lorem Ipsum
                                        available,
                                        but the majority have suffered alteration in some form</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <div class="service-info d-flex align-items-center">
                                <div class="service-img me-3 rounded-circle">
                                    <img src="{{asset('img/s3.png')}}"/>
                                </div>
                                <div>
                                    <span class="service-heading">App Design</span>
                                    <p class="mb-0 service-title">There are many variations of passages of Lorem Ipsum
                                        available,
                                        but the majority have suffered alteration in some form</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <div class="service-info d-flex align-items-center">
                                <div class="service-img me-3 rounded-circle">
                                    <img src="{{asset('img/s4.png')}}"/>
                                </div>
                                <div>
                                    <span class="service-heading">Web Development</span>
                                    <p class="mb-0 service-title">There are many variations of passages of Lorem Ipsum
                                        available,
                                        but the majority have suffered alteration in some form</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            @if(@$user->achievements)
            <div class="container">
                <div class="main-our-service mb-4">
                    <div class="service-header-title">
                        <h2 class="mb-4">Achievements</h2>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="service-info d-flex align-items-center">
                                <div>
                                   
                                    <p class="mb-0 service-title">{{@$user->achievements}}</p>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
            @endif
      
            {{--Qr code--}}
            <!-- <div class="main-Qr-section mb-5">
                <div class="qr-header-title">
                    <h2 class="mb-5 text-center">QR Code</h2>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="text-center mb-4">
                            <img src="{{asset('img/newqr.png')}}" class="qr-img"/>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="text-center">
                            <img src="{{asset('img/newgirl.png')}}" width="125px"
                                 class="qr-logo rounded-circle"/>
                            <div class="mt-4">
                                <button type="button" class="btn btn-lg Qr-btn" disabled>Download My QR Code
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

            {{--business-hour--}}
            <!-- <div class="container">
                <div class="main-business mb-4">
                    <div class="business-heading">
                        <h2 class="mb-4">Business Hours</h2>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="col-lg-6 mb-3">
                            <div class="business-days">
                                <p class="mb-0 business-title">Sunday : 08:10 - 20:00</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="business-days">
                                <p class="mb-0 business-title">Monday : 08:10 - 20:00</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="business-days">
                                <p class="mb-0 business-title">Tuesday : 08:10 - 20:00</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="business-days">
                                <p class="mb-0 business-title">Wednesday : 08:10 - 10:00</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="business-days">
                                <p class="mb-0 business-title">Thursday : 08:10 - 20:00</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="business-days">
                                <p class="mb-0 business-title">Friday : 08:10 - 20:00</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="business-days">
                                <p class="mb-0 business-title">Saturday : Closed</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div> -->

            {{--contact us--}}

            <!-- <div class="container py-4">
                <h2 class="contact-heading mb-4 text-center">Contact Us</h2>
                <div class="main-contact">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="row">
                                <label for="basic-url" class="form-label mb-0">Your Name</label>
                                <div class="col-12 mb-3 input-group">
                                    <span class="input-group-text bg-white contact-input border-end-0"
                                          id="basic-addon1"><i
                                                class="far fa-user"></i></span>
                                    <input type="text" class="form-control contact-input border-start-0"
                                           id="inputAddress" placeholder="Full Name">
                                </div>

                                <label for="basic-url" class="form-label mb-0">E-mail</label>
                                <div class="col-12 mb-3 input-group">
                                    <span class="input-group-text bg-white contact-input border-end-0"
                                          id="basic-addon1"><i
                                                class="far fa-envelope"></i></span>
                                    <input type="text" class="form-control contact-input border-start-0"
                                           id="inputAddress" placeholder="E-mail Address">
                                </div>

                                <label for="inputAddress" class="form-label mb-0">Phone</label>
                                <div class="col-12 mb-3 input-group">
                                    <span class="input-group-text bg-white contact-input border-end-0"
                                          id="basic-addon1"><i
                                                class="fas fa-phone"></i></span>
                                    <input type="text" class="form-control contact-input border-start-0"
                                           id="inputAddress" placeholder="Mobile Number">
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="exampleFormControlTextarea1" class="form-label">Your Message</label>
                                    <textarea class="form-control contact-input" id="exampleFormControlTextarea1"
                                              rows="7" placeholder="Type a Message..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button type="button" class="btn contact-btn px-4">Send Message</button>
                        </div>
                    </div>
                </div>
                <div class="d-sm-flex justify-content-center mt-5">
                    <button type="submit" class="vcard-five-btn mt-4 btn d-block text-white">
                        <i class="fas fa-download me-2"></i> Download Vcard
                    </button>
                    {{--share btn--}}
                    <button type="button" class="share-btn text-white d-block btn mt-4 ms-sm-3">
                        <a href="#" class="text-white text-decoration-none">
                            <i class="fas fa-share-alt me-2"></i>Share</a>
                    </button>
                </div>
                <br>
                <div class="m-2 ">
                    <iframe width="100%" height="300px"
                            src='https://maps.google.de/maps?q=White+House,+TN,+USA/&output=embed' frameborder="0"
                            scrolling="no" marginheight="0" marginwidth="0" style="border-radius: 10px;"></iframe>
                </div>
            </div> -->
        </div>
    </div>
</div>
<script type="text/javascript" src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/front-third-party.js') }}"></script>
<script src="{{ asset('js/slider/js/slick.min.js') }}" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $('.testimonial-vcard').slick({
        dots: true,
        infinite: true,
        speed: 300,
        autoplay: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
    });
</script>

<script>
    $('.product-vcard').slick({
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
    $('.gallery-vcard').slick({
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
