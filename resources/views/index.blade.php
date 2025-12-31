@extends('maindesign')
@section('slider')
<div class="slider-area position-relative">
    <div class="slider-active">

        <div class="single-slider slider-height d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-9 col-md-8 col-sm-9">
                        <div class="hero__caption">
                            <span>Committed to success</span>
                            <h1 class="cd-headline letters scale">
                                We care about your
                                <strong class="cd-words-wrapper">
                                    <b class="is-visible">health</b>
                                    <b>sushi</b>
                                    <b>steak</b>
                                </strong>
                            </h1>
                            <p>
                                Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                            </p>
                            <a href="#" class="btn hero-btn">
                                Appointment <i class="ti-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
@section('About')
 <div class="about-area section-padding2">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-10">
                    <div class="about-caption mb-50">
                        <!-- Section Tittle -->
                        <div class="section-tittle section-tittle2 mb-35">
                            <span>About Our Company</span>
                            <h2>Welcome To Our Hospital</h2>
                        </div>
                        <p>There arge many variations ohf pacgssages of sorem gpsum ilable, but the majority have suffered alteration in some form, by ected humour, or randomised words whi.</p>
                        <div class="about-btn1 mb-30">
                            <a href="{{route('all_doctors')}}" class="btn about-btn">Find Doctors .<i class="ti-arrow-right"></i></a>
                        </div>
                        
                    </div>
                </div>
                
                <div class="col-lg-6 col-md-12">
                    <!-- about-img -->
                    <div class="about-img ">
                        <div class="about-font-img d-none d-lg-block">
                            <img src="front-end/assets/img/gallery/about2.png" alt="">
                        </div>
                        <div class="about-back-img ">
                            <img src="front-end/assets/img/gallery/about1.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('doctors')
<div class="team-area section-padding30">
        <div class="container">
            <!-- Section Tittle -->
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-tittle text-center mb-100">
                        <span>Our Doctors</span>
                        <h2>Our Specialist</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- single Tem -->
                 @foreach($doctors as $doctor)
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                    <div class="single-team mb-30">
                        <div class="team-img">
                            <img style="height:100%; width:100%;" src="{{asset('proj_img/'.$doctor->doctor_image)}}" alt="{{$doctor->doctor_image}}">
                        </div>
                        <div class="team-caption">
                            <h3><a href="#">{{$doctor->doctor_name}}</a></h3>
                            <span>{{$doctor->specialty}}</span>
                            <!-- Team social -->
                            <div class="team-social">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fas fa-globe"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
           
            </div>
        </div>
    </div>

@endsection
@section('contact')
<div class="contact-form-main">
        <div class="container">
            <div class="row justify-content-end">
                <div class="col-xl-7 col-lg-7">
                    <div class="form-wrapper">
                        <!--Section Tittle  -->
                        <div class="form-tittle">
                            <div class="row ">
                                <div class="col-xl-12">
                                    <div class="section-tittle section-tittle2">
                                        <span>Appointment Apply Form</span>
                                        <h2>Appointment Form</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End Section Tittle  -->
                        <form id="contact-form" action="{{route('appointment')}}" method="POST">
                            @csrf
                            @if(session('appoint_message'))
                            <p class="bg bg-primary" >
                                your request submitted successfully
                            </p>
                            @endif
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-box user-icon mb-30">
                                        <input type="text" name="name" placeholder="Name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-box email-icon mb-30">
                                        <input type="text" name="Phone" placeholder="Phone" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 mb-30">
                                    <div class="select-itms">
                                        <select name="speciality" id="select2">
                                            @foreach($doctors as $doctor)
                                            <option value="{{$doctor->specialty}}">Speciality --- {{$doctor->specialty}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-box subject-icon mb-30">
                                        <input type="Email" name="Email" placeholder="Email" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-box message-icon mb-65">
                                        <textarea name="message" id="message" placeholder="Message"></textarea>
                                    </div>
                                    <div class="submit-info">
                                        <button class="btn" type="submit">Appoint Now <i class="ti-arrow-right"></i> </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- contact left Img-->
        <div class="from-left d-none d-lg-block">
                            <img src="front-end/assets/img/gallery/team1.png" alt="">
            <img src="front-end/assets/img/gallery/contact_form.png" alt="">
        </div>
    </div>
@endsection
@section('blog')
<div class="home_blog-area section-padding30">
        <div class="container">
            <div class="row justify-content-sm-center">
                <div class="cl-xl-7 col-lg-8 col-md-10">
                    <!-- Section Tittle -->
                    <div class="section-tittle text-center mb-70">
                        <span>Oure recent news</span>
                        <h2>OurNews From Blog</h2>
                    </div> 
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="single-blogs mb-30">
                        <div class="blog-img">
                            <img src="front-end/assets/img/gallery/blog1.png" alt="">
                        </div>
                        <div class="blogs-cap">
                            <div class="date-info">
                                <span>Health</span>
                                <p>Nov 30, 2020</p>
                            </div>
                            <!-- <h4><a href="front-end/blog_details.html">Amazing Places To Visit In Summer</a></h4> -->
                            <!-- <a href="front-end/blog_details.html" class="read-more1">Read more</a> -->
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="single-blogs mb-30">
                        <div class="blog-img">
                            <img src="front-end/assets/img/gallery/blog2.png" alt="">
                        </div>
                        <div class="blogs-cap">
                            <div class="date-info">
                                <span>Checkup</span>
                                <p>Nov 30, 2020</p>
                            </div>
                            <!-- <h4><a href="front-end/blog_details.html">Developing Creativithout Losing Visual</a></h4> -->
                            <!-- <a href="front-end/blog_details.html" class="read-more1">Read more</a> -->
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="single-blogs mb-30">
                        <div class="blog-img">
                            <img src="front-end/assets/img/gallery/blog3.png" alt="">
                        </div>
                        <div class="blogs-cap">
                            <div class="date-info">
                                <span>Operation</span>
                                <p>Nov 30, 2020</p>
                            </div>
                            <!-- <h4><a href="front-end/blog_details.html">Winter Photography Tips from Glenn</a></h4> -->
                            <!-- <a href="front-end/blog_details.html" class="read-more1">Read more</a> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('footer')
<footer>
    <div class="footer-area">
        <div class="container">
            <div class="row">

                <!-- About Hospital -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h4>About MediCare Hospital</h4>
                    <p>Committed to providing the best healthcare services with professional doctors, modern facilities, and compassionate care. Your health is our priority.</p>
                    <div class="mt-3">
                        <p><i class="fas fa-award"></i> <strong>JCI Accredited</strong></p>
                        <p><i class="fas fa-user-md"></i> <strong>200+ Specialist Doctors</strong></p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('index') }}">Home</a></li>
                        <li><a href="{{ route('all_doctors') }}">Doctors</a></li>
                        <li><a href="{{ route('appointment.form') }}">Appointment</a></li>
                        <li><a href="#services">Our Services</a></li>
                        <li><a href="#departments">Departments</a></li>
                        <li><a href="{{route('about')}}">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h4>Contact Info</h4>
                    <p><i class="fas fa-envelope"></i> info@medicarehospital.com</p>
                    <p><i class="fas fa-phone"></i> +123 456 7890</p>
                    <p><i class="fas fa-phone-alt"></i> Emergency: 123</p>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Medical Street, Health City</p>
                    <p><i class="far fa-clock"></i> 24/7 Emergency Services</p>
                </div>

                <!-- Social Media -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h4>Follow Us</h4>
                    <p>Stay connected for health tips and updates</p>
                    <div class="footer-social mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                    
                    <!-- Newsletter -->
                    <div class="mt-4">
                        <h5>Newsletter</h5>
                        <p>Subscribe for health updates</p>
                        <form class="hospital-form">
                            <div class="input-group">
                                <input type="email" class="form-control" placeholder="Your email">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            <!-- Bottom -->
            <div class="footer-bottom">
                <p>© {{ date('Y') }} MediCare Hospital Management System | All Rights Reserved</p>
                <p class="mt-2">
                    <a href="#" style="color: rgba(255,255,255,0.7); text-decoration: none; margin: 0 10px;">Privacy Policy</a> | 
                    <a href="#" style="color: rgba(255,255,255,0.7); text-decoration: none; margin: 0 10px;">Terms of Service</a> | 
                    <a href="#" style="color: rgba(255,255,255,0.7); text-decoration: none; margin: 0 10px;">Sitemap</a>
                </p>
            </div>
        </div>
    </div>
</footer>
@endsection