<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="{{ asset('images/logos/logos.png') }}" type="image/png">
<title>Santa Rosa Senior High School</title>
<style>
/* Base */
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background: #fdfdfd;
  color: #333;
  line-height: 1.6;
}
a {
  text-decoration: none;
  color: inherit;
  transition: 0.3s;
}
h2 {
  margin-bottom: 1rem;
  font-size: 2rem;
  color: #2c3e50;
}
p, li {
  line-height: 1.6;
  color: #555;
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
  background: #094623;
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.navbar-logo {
  display: flex;
  align-items: center;
  font-weight: bold;
  font-size: 1.2rem;
  color: #fff;
}
.navbar-logo img {
  height: 40px;
  margin-right: 10px;
  border-radius: 6px;
}
.navbar-links {
  display: flex;
  gap: 15px;
  align-items: center;
}
.navbar-links a {
  padding: 6px 12px;
  border-radius: 6px;
  font-weight: bold;
  color: #fff;
}
.navbar-links a:hover {
  background: #27ae60;
}

/* Hamburger menu */
.hamburger {
  display: none;
  flex-direction: column;
  gap: 5px;
  cursor: pointer;
}
.hamburger span {
  width: 25px;
  height: 3px;
  background: #fff;
  border-radius: 3px;
}

@media(max-width:768px) {
  .navbar-links {
    display: none;
    flex-direction: column;
    gap: 10px;
    background: #fff;
    position: absolute;
    top: 60px;
    right: 20px;
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  }
  .navbar-links.active { display: flex; }
  .hamburger { display: flex; }
  .navbar-links a {
    color: #094623;
  }
  .navbar-links a:hover {
    background: #27ae60;
    color: #fff;
  }
}

/* Video / Carousel */
.carousel-container {
  position: relative;
  width: 100%;
  height: 100vh; /* full height desktop */
  overflow: hidden;
  border-bottom-left-radius: 20px;
  border-bottom-right-radius: 20px;
  box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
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
    height: 50vh; /* shorter video on mobile */
  }
}

/* CTA below video */
.cta {
  text-align: center;
  margin: 2rem 0;
}
.cta a {
  background: #094623;
  padding: 12px 28px;
  border-radius: 50px;
  color: #fff;
  font-weight: bold;
  font-size: 1.1rem;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  transition: 0.3s;
}
.cta a:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

/* Sections */
main section {
  padding: 3rem 1rem;
  max-width: 900px;
  margin: 0 auto 2rem auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 15px 15px rgba(0, 0, 0, 0.05);
}
main section ul li {
  margin-bottom: 0.5rem;
}
/* Center all section headings */
main section h2 {
  text-align: center;
}


/* Footer */
.footer {
  background: #094623;
  color: #fff;
  padding: 2rem 1rem;
  text-align: center;
  font-size: 0.9rem;
  border-top: 2px solid #27ae60;
}

/* Utility */
.container { padding: 0 1rem; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <a href="/" class="navbar-logo">
    <img src="{{ asset('images/logos/logos.png') }}" alt="Logo"> SRSHS
  </a>
  <div class="hamburger" onclick="toggleMenu()"><span></span><span></span><span></span></div>
  <div class="navbar-links" id="navbarMenu">
    @if(Auth::check() || Auth::guard('students')->check())
      @if(Auth::check())
        <a href="/admin/dashboard">Admin Dashboard</a>
      @elseif(Auth::guard('students')->check())
        <a href="/student/dashboard">Student Dashboard</a>
      @endif
      <a href="/logout" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Log Out</a>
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
      <p>"Edu-KALIDAD for Olanggohanons" We are dedicated to fostering an environment of learning and growth. Our teachers and staff work tirelessly to ensure that every student has the resources they need to succeed.

Our Senior High students showcased their talents in cooking, baking, sewing, and welding proving that skills and passion pave the way to success! Watch as they take a step closer to their dream careers!

Join us today and start your journey towards excellence!.</p>
    </div>
  </section>

  <!-- Programs Section -->
  <section class="programs">
    <div class="container">
      <h2>Programs & Clusters Offered</h2>
      <ul>
        <li>Academic Clusters (STEM, ABM, HUMSS)</li>
        <li>Techpro Clusters (TVL, ICT)</li>
        <li>Sports Track</li>
        <li>Arts and Design Track</li>
      </ul>
    </div>
  </section>

  <!-- Mission & Vision Section -->
  <section class="mission-vision">
    <div class="container">
      <h2>Mission & Vision</h2>
      <p><strong>Mission:</strong> To provide accessible, relevant, and quality senior high school education to all learners.</p>
      <p><strong>Vision:</strong> A leading institution producing globally competitive, value-driven graduates.</p>
    </div>
  </section>
</main>

<!-- Footer -->
<footer class="footer">
  Santa Rosa Senior High School<br>All Rights Reserved.<br>&copy; 2025
</footer>

<script>
  function toggleMenu() {
    document.getElementById('navbarMenu').classList.toggle('active');
  }
</script>
</body>
</html>
