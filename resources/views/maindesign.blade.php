<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('front-end/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-end/assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Variables */
        :root {
            --hospital-blue: #1a73e8;
            --dark-blue: #0d47a1;
            --clean-white: #ffffff;
            --soft-gray: #f8f9fa;
            --teal-accent: #17a2b8;
            --emergency-red: #e53935;
            --light-teal: #d1ecf1;
        }

        /* General Styles */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Sticky header */
        .header-sticky {
            position: sticky;
            top: 0;
            z-index: 999;
            background: linear-gradient(135deg, var(--hospital-blue) 0%, var(--dark-blue) 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        /* Logo */
        .logo a {
            font-size: 28px;
            font-weight: 700;
            color: var(--clean-white) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .logo a:before {
            content: "🏥";
            margin-right: 10px;
            font-size: 24px;
        }

        .logo a:hover {
            transform: translateY(-2px);
            color: var(--light-teal) !important;
        }

        /* Navigation */
        .main-menu ul {
            padding: 0;
            margin: 0;
        }

        #navigation {
            display: flex;
            justify-content: center;
            list-style: none;
        }

        #navigation li {
            position: relative;
            margin: 0 15px;
        }

        #navigation li a {
            color: var(--clean-white);
            font-weight: 500;
            padding: 8px 0;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            font-size: 16px;
        }

        #navigation li a:hover {
            color: var(--light-teal);
        }

        #navigation li a:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--light-teal);
            transition: width 0.3s ease;
        }

        #navigation li a:hover:after {
            width: 100%;
        }

        /* Header Button */
        .btn.header-btn {
            background: linear-gradient(135deg, var(--teal-accent) 0%, #0d8aa8 100%);
            color: var(--clean-white);
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .btn.header-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(23, 162, 184, 0.4);
            color: var(--clean-white);
            text-decoration: none;
        }

        /* Main Content Sections */
        section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .section-title h2 {
            color: var(--dark-blue);
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--teal-accent);
        }

        /* Back-to-top button */
        #back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--hospital-blue) 0%, var(--dark-blue) 100%);
            color: var(--clean-white);
            padding: 12px 14px;
            border-radius: 50%;
            display: none;
            cursor: pointer;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(26, 115, 232, 0.3);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        #back-to-top:hover {
            background: linear-gradient(135deg, var(--dark-blue) 0%, #0b3d91 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(26, 115, 232, 0.4);
        }

        /* Footer */
        .footer-area {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--hospital-blue) 100%);
            color: var(--clean-white);
            padding: 60px 0 20px;
        }

        .footer-area h4 {
            color: var(--clean-white);
            margin-bottom: 20px;
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-area h4:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--teal-accent);
        }

        .footer-area p {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.8;
        }

        .footer-area ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-area ul li {
            margin-bottom: 10px;
        }

        .footer-area ul li a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-area ul li a:hover {
            color: var(--light-teal);
            transform: translateX(5px);
        }

        .footer-social {
            display: flex;
            gap: 10px;
        }

        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.3s ease;
            color: var(--clean-white);
            text-decoration: none;
        }

        .footer-social a:hover {
            background: var(--teal-accent);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.7);
            margin: 0;
            font-size: 14px;
        }

        /* Emergency Alert */
        .emergency-alert {
            background: linear-gradient(135deg, var(--emergency-red) 0%, #c62828 100%);
            color: var(--clean-white);
            padding: 12px 20px;
            text-align: center;
            font-weight: 600;
            animation: pulse 2s infinite;
            margin-bottom: 0;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.8; }
            100% { opacity: 1; }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .section-title h2 {
                font-size: 30px;
            }
            
            #navigation {
                flex-direction: column;
                text-align: center;
            }
            
            #navigation li {
                margin: 8px 0;
            }
        }

        @media (max-width: 768px) {
            .header-sticky {
                padding: 10px 0;
            }
            
            .logo a {
                font-size: 22px;
            }
            
            .btn.header-btn {
                padding: 10px 20px;
                font-size: 13px;
            }
            
            .section-title h2 {
                font-size: 26px;
            }
            
            section {
                padding: 60px 0;
            }
            
            .footer-area {
                padding: 40px 0 15px;
            }
        }

        @media (max-width: 576px) {
            #back-to-top {
                bottom: 20px;
                right: 20px;
                padding: 10px 12px;
            }
            
            .footer-social {
                justify-content: center;
            }
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        /* Card Styles for Doctors/Content */
        .hospital-card {
            background: var(--clean-white);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .hospital-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        /* Form Styles */
        .hospital-form input,
        .hospital-form textarea,
        .hospital-form select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .hospital-form input:focus,
        .hospital-form textarea:focus,
        .hospital-form select:focus {
            border-color: var(--teal-accent);
            box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
        }

        .hospital-form button[type="submit"] {
            background: linear-gradient(135deg, var(--hospital-blue) 0%, var(--dark-blue) 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .hospital-form button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 115, 232, 0.3);
        }
    </style>
</head>
<body>

<!-- Emergency Alert -->
<div class="emergency-alert">
    <i class="fas fa-phone-alt"></i> Emergency: Call 123 | 24/7 Emergency Services Available
</div>

<!-- ================= HEADER ================= -->
<header class="header-area header-sticky">
    <div class="main-header">
        <div class="container-fluid">
            <div class="row align-items-center">

                <!-- Logo -->
                <div class="col-xl-2 col-lg-2 col-md-6 col-6">
                    <div class="logo">
                        <a href="{{ route('index') }}">MediCare Hospital</a>
                    </div>
                </div>

                <!-- Menu -->
                <div class="col-xl-8 col-lg-8 d-none d-lg-block">
                    <div class="main-menu text-center">
                        <nav>
                            <ul id="navigation">
                                <li><a href="{{ route('index') }}">Home</a></li>
                                <li><a href="{{ route('all_doctors') }}">Doctors</a></li>
                                <li><a href="{{ route('appointment.form') }}">Appointment</a></li>
                                <li><a href="#services">Services</a></li>
                                <li><a href="#departments">Departments</a></li>

                                @auth
                                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                @else
                                    <li><a href="{{ route('login') }}">Login</a></li>
                                    <li><a href="{{ route('register') }}">Register</a></li>
                                @endauth
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Button -->
                <div class="col-xl-2 col-lg-2 col-md-6 col-6 text-right">
                    <a href="{{ route('appointment.form') }}" class="btn header-btn">
                        <i class="fas fa-calendar-check"></i> Appointment
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="col-12 d-lg-none text-center mt-3">
                    <div class="mobile-menu">
                        <nav>
                            <ul id="navigation" style="flex-direction: column;">
                                <li><a href="{{ route('index') }}">Home</a></li>
                                <li><a href="{{ route('all_doctors') }}">Doctors</a></li>
                                <li><a href="{{ route('appointment.form') }}">Appointment</a></li>
                                <li><a href="#services">Services</a></li>
                                @auth
                                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                @else
                                    <li><a href="{{ route('login') }}">Login</a></li>
                                    <li><a href="{{ route('register') }}">Register</a></li>
                                @endauth
                            </ul>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>

<!-- ================= SLIDER ================= -->
@yield('slider')

<!-- ================= ABOUT ================= -->
@yield('About')

<!-- ================= DOCTORS ================= -->
@yield('doctors')

<!-- ================= CONTACT / APPOINTMENT ================= -->
@yield('contact')

<!-- ================= userView ================= -->
@yield('userpart')
<!-- ================= BLOG ================= -->
@yield('blog')

<!-- ================= FOOTER ================= -->
@yield('footer')

<!-- Back-to-top button -->
<a href="#" id="back-to-top" title="Back to Top">
    <i class="fas fa-chevron-up"></i>
</a>

<!-- JS -->
<script src="{{ asset('front-end/assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('front-end/assets/js/bootstrap.min.js') }}"></script>
<script>
    // Back-to-top functionality
    $(document).ready(function() {
        // Back to top
        $(window).scroll(function() {
            if ($(this).scrollTop() > 200) {
                $('#back-to-top').fadeIn();
            } else {
                $('#back-to-top').fadeOut();
            }
        });

        $('#back-to-top').click(function(e) {
            e.preventDefault();
            $('html, body').animate({scrollTop: 0}, 800);
            return false;
        });

        // Mobile menu toggle
        $('.mobile-menu-toggle').click(function() {
            $('.mobile-menu').slideToggle();
        });

        // Smooth scrolling for anchor links
        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            if(target.length) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 1000);
            }
        });

        // Add active class to navigation links
        $(window).scroll(function() {
            var scrollDistance = $(window).scrollTop();
            
            $('section').each(function(i) {
                if ($(this).position().top <= scrollDistance + 100) {
                    $('nav ul li a.active').removeClass('active');
                    $('nav ul li a').eq(i).addClass('active');
                }
            });
        }).scroll();
    });
</script>

</body>
</html>