<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logos/logos.png') }}" type="image/png">
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#094623">
    <meta name="description" content="Santa Rosa Senior High School - Edu-KALIDAD for Olanggohanons">
    <link rel="apple-touch-icon" href="{{ asset('images/logos/logos.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>Santa Rosa Senior High School</title>
    <style>
        /* Base */
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: #f8fdf9;
            color: #333;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: 0.3s;
        }

        h2 {
            margin-bottom: 1.5rem;
            font-size: 2.2rem;
            color: #094623;
            text-align: center;
            position: relative;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, #094623, #27ae60);
            border-radius: 2px;
        }

        p,
        li {
            line-height: 1.7;
            color: #444;
            /* Darker for better readability */
        }

        ul {
            padding-left: 1.2rem;
            margin: 0;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #094623, #0d5c2e);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .navbar-logo {
            display: flex;
            align-items: center;
            font-weight: bold;
            font-size: 1.3rem;
            color: #fff;
        }

        .navbar-logo img {
            height: 45px;
            margin-right: 12px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .navbar-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .navbar-links a {
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .navbar-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .navbar-links a:hover::before {
            left: 100%;
        }

        .navbar-links a:hover {
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        /* Install App Button */
        .install-app {
            background: linear-gradient(135deg, #27ae60, #219652);
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: bold;
            color: #fff;
            cursor: pointer;
            border: none;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
            transition: all 0.3s;
        }

        .install-app:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
        }

        /* Hamburger menu */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .hamburger:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: 0.3s;
        }

        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            box-shadow: 0 -2px 20px rgba(0, 0, 0, 0.1);
            z-index: 99;
            padding: 8px 0;
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s;
            color: #666;
            font-size: 0.75rem;
        }

        .mobile-nav-item.active {
            color: #094623;
            background: rgba(9, 70, 35, 0.1);
        }

        .mobile-nav-item .icon {
            font-size: 1.4rem;
            margin-bottom: 4px;
        }

        .mobile-nav-item:hover {
            color: #094623;
            transform: translateY(-2px);
        }

        @media(max-width:768px) {
            .navbar-links {
                display: none;
                flex-direction: column;
                gap: 12px;
                background: #fff;
                position: absolute;
                top: 100%;
                right: 20px;
                left: 20px;
                padding: 1.5rem;
                border-radius: 12px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                border: 1px solid #e0e0e0;
            }

            .navbar-links.active {
                display: flex;
            }

            .hamburger {
                display: flex;
            }

            .navbar-links a {
                color: #094623 !important;
                /* Ensure text is visible */
                text-align: center;
                padding: 12px;
                border: 1px solid #e0e0e0;
                background: #fff;
            }

            .navbar-links a:hover {
                background: #094623;
                color: #fff !important;
                border-color: #094623;
            }

            .install-app {
                margin-top: 10px;
                width: 100%;
                text-align: center;
            }

            /* Show mobile bottom nav on mobile */
            .mobile-bottom-nav {
                display: flex;
                justify-content: space-around;
            }

            /* Adjust main content padding for mobile nav */
            main {
                padding-bottom: 70px;
            }
        }

        /* Video / Carousel */
        .carousel-container {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            border-bottom-left-radius: 25px;
            border-bottom-right-radius: 25px;
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .carousel-media {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* Adjust video height for mobile */
        @media(max-width:768px) {
            .carousel-container {
                height: 60vh;
            }
        }

        /* CTA below video */
        .cta {
            text-align: center;
            margin: 3rem 0;
            padding: 0 1rem;
        }

        .cta a {
            background: linear-gradient(135deg, #094623, #27ae60);
            padding: 16px 40px;
            border-radius: 50px;
            color: #fff;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 6px 20px rgba(9, 70, 35, 0.3);
            transition: all 0.3s;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .cta a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .cta a:hover::before {
            left: 100%;
        }

        .cta a:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(9, 70, 35, 0.4);
        }

        /* Sections */
        main section {
            padding: 4rem 1rem;
            max-width: 1000px;
            margin: 0 auto 3rem auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
        }

        main section ul li {
            margin-bottom: 0.8rem;
            padding-left: 0.5rem;
            color: #444;
            /* Darker text for better readability */
        }

        /* Map Section */
        .map-container {
            background: linear-gradient(135deg, #f8fdf9, #e8f5e8);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .map-content {
            padding: 3rem 2rem;
            text-align: center;
        }

        .map-placeholder {
            background: linear-gradient(135deg, #094623, #27ae60);
            height: 300px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        .map-placeholder::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" opacity="0.1"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>');
            background-size: 100px;
            background-position: center;
        }

        .map-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .map-info-item {
            text-align: center;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            color: #333;
            /* Ensure text is visible */
        }

        .map-info-item .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #094623;
        }

        .map-info-item h3 {
            color: #094623;
            margin-bottom: 0.8rem;
        }

        .map-info-item p {
            color: #555;
            margin: 0;
        }

        /* Install Prompt */
        .install-prompt {
            position: fixed;
            bottom: 90px;
            right: 20px;
            background: linear-gradient(135deg, #094623, #0d5c2e);
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            max-width: 320px;
            transform: translateY(150%);
            transition: transform 0.4s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .install-prompt.active {
            transform: translateY(0);
        }

        .install-prompt-content {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .install-prompt-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .install-prompt button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            color: #fff;
            /* Ensure button text is white */
        }

        .install-prompt-install {
            background: linear-gradient(135deg, #27ae60, #219652);
            color: white;
        }

        .install-prompt-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.4);
        }

        .install-prompt-dismiss {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
        }

        .install-prompt-dismiss:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #094623, #0d5c2e);
            color: #fff;
            padding: 3rem 1rem;
            text-align: center;
            font-size: 0.95rem;
            border-top: 3px solid #27ae60;
        }

        .footer-content {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            text-align: left;
        }

        .footer-section h3 {
            color: #27ae60;
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: #fff;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #27ae60;
        }

        .footer-section p {
            color: #fff;
            /* White text in footer */
            opacity: 0.9;
        }

        /* Utility */
        .container {
            padding: 0 1rem;
        }

        .text-center {
            text-align: center;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        main section {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Ensure all text is properly visible */
        strong {
            color: #094623;
        }

        /* Mission & Vision specific styling */
        .mission-vision p {
            color: #444;
            background: rgba(9, 70, 35, 0.05);
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #27ae60;
        }

        /* Programs specific styling */
        .programs ul li {
            background: rgba(9, 70, 35, 0.05);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #27ae60;
        }

        /* About specific styling */
        .about p {
            background: rgba(9, 70, 35, 0.05);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar" id="home">
        <a href="/" class="navbar-logo">
            <img src="{{ asset('images/logos/logos.png') }}" alt="Logo"> SRSHS
        </a>
        <div class="hamburger" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="navbar-links" id="navbarMenu">
            @if (Auth::check() || Auth::guard('students')->check())
                @if (Auth::check())
                    <a href="/admin/dashboard">Admin Dashboard</a>
                @elseif(Auth::guard('students')->check())
                    <a href="/student/dashboard">Student Dashboard</a>
                @endif
                <a href="/logout" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Log
                    Out</a>
                <form id="logout-form" action="/logout" method="POST" style="display:none;">
                    @csrf
                    <input type="hidden" name="guard" value="{{ Auth::check() ? 'web' : 'students' }}">
                </form>
            @else
                <a href="/login">Log In</a>
                <a href="/public_student/student_register">Enroll Now</a>
            @endif
        </div>
    </nav>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-bottom-nav">
        <a href="#home" class="mobile-nav-item active" onclick="navigateTo('home')">
            <div class="icon">🏠</div>
            <span>Home</span>
        </a>
        <a href="#programs" class="mobile-nav-item" onclick="navigateTo('programs')">
            <div class="icon">📚</div>
            <span>Programs</span>
        </a>
        <a href="#about" class="mobile-nav-item" onclick="navigateTo('about')">
            <div class="icon">🏫</div>
            <span>About</span>
        </a>
        <a href="#location" class="mobile-nav-item" onclick="navigateTo('location')">
            <div class="icon">📍</div>
            <span>Location</span>
        </a>
    </nav>

    <!-- Install Prompt -->
    <div class="install-prompt" id="installPrompt">
        <div class="install-prompt-content">
            <h4 style="margin: 0 0 10px 0; color: #ffffffff;">📱 Install SRSHS App</h4>
            <p style="margin: 0 0 15px 0; font-size: 0.9rem; opacity: 0.9; color: white;">Get the full experience with
                faster loading!</p>
            <div class="install-prompt-buttons">
                <button class="install-prompt-dismiss" id="dismissPrompt">Later</button>
                <button class="install-prompt-install" id="installPromptButton">Install Now</button>
            </div>
        </div>
    </div>

    <!-- Main -->
    <main>
        <!-- Video Section -->
        <div class="carousel-container">
            <video class="carousel-media" autoplay muted loop playsinline>
                <source src="{{ asset('images/logos/video.mp4') }}" type="video/mp4">
            </video>
        </div>

        <!-- Enroll CTA below video -->
        <div class="cta">
            <a href="{{ route('student_register.form') }}">Enroll Now</a>
        </div>

        <!-- About Section -->
        <section class="about">
            <div class="container">
                <h2>About Us</h2>
                <p>"Edu-KALIDAD for Olanggohanons" We are dedicated to fostering an environment of learning and growth.
                    Our teachers and staff work tirelessly to ensure that every student has the resources they need to
                    succeed.
                    Our Senior High students showcased their talents in cooking, baking, sewing, and welding proving
                    that skills and passion pave the way to success! Watch as they take a step closer to their dream
                    careers!
                    Join us today and start your journey towards excellence!</p>
            </div>
        </section>

        <!-- Programs Section -->
        <section class="programs" id="programs">
            <div class="container">
                <h2>Programs & Clusters Offered</h2>

                @if (isset($strands) && $strands->isNotEmpty())
                    @foreach ($strands as $cluster => $strands)
                        <h3 style="margin-top:1rem; color:#094623;">{{ $cluster }}</h3>
                        <ul>
                            @foreach ($strands as $strand)
                                <li><strong>{{ $strand->Strand_Name }}</strong>
                                    @if ($strand->description)
                                        - {{ $strand->description }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                @else
                    <p>No programs available at this time.</p>
                @endif
            </div>
        </section>

        <!-- Mission & Vision Section -->
        <section class="mission-vision" id="about">
            <div class="container">
                <h2>Mission & Vision</h2>
                <p><strong>Mission:</strong> To provide accessible, relevant, and quality senior high school education
                    to all learners through innovative teaching methods and comprehensive programs.</p>
                <p><strong>Vision:</strong> A leading institution producing globally competitive, value-driven graduates
                    who contribute positively to society and the nation's development.</p>
            </div>
        </section>

        <!-- Location Section -->
        <section class="map-container" id="location">
            <div class="map-content">
                <h2>Our Location</h2>
                <p style="color: #555;">Visit our campus and discover the perfect environment for learning and growth.
                </p>

                <!-- Google Maps Embed -->
                <div class="map-embed-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!4v1759928064848!6m8!1m7!1sOfpHZ37v6AQ83UY35-nF_w!2m2!1d15.42809355775142!2d120.9688383750656!3f14.249558!4f0!5f0.7820865974627469"
                        width="100%" height="400" style="border:0; border-radius: 15px;" allowfullscreen=""
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="map-info">
                    <div class="map-info-item">
                        <div class="icon">🕒</div>
                        <h3>Office Hours</h3>
                        <p>Monday - Friday<br>7:00 AM - 5:00 PM</p>
                    </div>
                    <div class="map-info-item">
                        <div class="icon">📞</div>
                        <h3>Contact Info</h3>
                        <p>Phone: +639158156010<br>Email: ellmsshs@gmail.com</p>
                    </div>
                    <div class="map-info-item">
                        <div class="icon">🚗 🏍️ 🛺</div>
                        <h3>Get Directions</h3>
                        <p>Easily accessible via public transportation and private vehicles</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Santa Rosa Senior High School</h3>
                <p>Providing quality education and shaping future leaders since our establishment.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="/">Home</a>
                <a href="#programs">Programs</a>
                <a href="#about">About Us</a>
                <a href="#location">Location</a>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>📍 Santa Rosa,3101 Nueva Ecija</p>
                <p>📞 +6391581560107</p>
                <p>✉️ ellmsshs@gmail.com</p>
            </div>
        </div>
        <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); color: white;">
            Santa Rosa Senior High School<br>All Rights Reserved.<br>&copy; 2025
        </div>
    </footer>

    <script>
        let deferredPrompt;
        const installPrompt = document.getElementById('installPrompt');
        const installButtonNav = document.getElementById('installButtonNav');
        const installPromptButton = document.getElementById('installPromptButton');
        const dismissPrompt = document.getElementById('dismissPrompt');

        // Toggle mobile menu
        function toggleMenu() {
            document.getElementById('navbarMenu').classList.toggle('active');
        }

        // Mobile navigation
        function navigateTo(sectionId) {
            // Update active nav items
            document.querySelectorAll('.mobile-nav-item').forEach(item => {
                item.classList.remove('active');
            });
            event.currentTarget.classList.add('active');

            // Scroll to section
            const element = document.getElementById(sectionId);
            if (element) {
                element.scrollIntoView({
                    behavior: 'smooth'
                });
            }

            // Close mobile menu if open
            document.getElementById('navbarMenu').classList.remove('active');
        }

        // Service Worker Registration
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('{{ asset('sw.js') }}')
                    .then(function(registration) {
                        console.log('Service Worker registered with scope:', registration.scope);
                    })
                    .catch(function(error) {
                        console.log('Service Worker registration failed:', error);
                    });
            });
        }

        // PWA Installation
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;

            // Show install button in navbar
            if (installButtonNav) {
                installButtonNav.style.display = 'block';
            }

            // Show install prompt after 3 seconds
            setTimeout(() => {
                if (deferredPrompt && !isAppInstalled() && !wasPromptDismissed()) {
                    installPrompt.classList.add('active');
                }
            }, 2000);
        });


        // Install button in navbar
        if (installButtonNav) {
            installButtonNav.addEventListener('click', async () => {
                if (!deferredPrompt) return;

                deferredPrompt.prompt();
                const {
                    outcome
                } = await deferredPrompt.userChoice;

                if (outcome === 'accepted') {
                    console.log('User accepted the install prompt');
                    installButtonNav.style.display = 'none';
                    installPrompt.classList.remove('active');
                }

                deferredPrompt = null;
            });
        }

        // Install prompt button
        if (installPromptButton) {
            installPromptButton.addEventListener('click', async () => {
                if (!deferredPrompt) return;

                deferredPrompt.prompt();
                const {
                    outcome
                } = await deferredPrompt.userChoice;

                if (outcome === 'accepted') {
                    console.log('User accepted the install prompt');
                    installButtonNav.style.display = 'none';
                }

                installPrompt.classList.remove('active');
                deferredPrompt = null;
            });
        }

        // Dismiss prompt
        if (dismissPrompt) {
            dismissPrompt.addEventListener('click', () => {
                installPrompt.classList.remove('active');
                localStorage.setItem('installPromptDismissed', Date.now().toString());
            });
        }

        // Check if app is already installed
        function isAppInstalled() {
            return window.matchMedia('(display-mode: standalone)').matches ||
                window.navigator.standalone === true;
        }

        // Check if prompt was recently dismissed
        function wasPromptDismissed() {
            const dismissedTime = localStorage.getItem('installPromptDismissed');
            if (!dismissedTime) return false;

            const sevenDays = 7 * 24 * 60 * 60 * 1000; // 7 days in milliseconds
            return (Date.now() - parseInt(dismissedTime)) < sevenDays;
        }

        // Hide install prompt if app is already installed
        if (isAppInstalled()) {
            if (installButtonNav) installButtonNav.style.display = 'none';
            installPrompt.classList.remove('active');
        }

        // Add scroll animations
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('main section');
            sections.forEach(section => {
                const sectionTop = section.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;

                if (sectionTop < windowHeight * 0.75) {
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }
            });
        });
    </script>
</body>

</html>
