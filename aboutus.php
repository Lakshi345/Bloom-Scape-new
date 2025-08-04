<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php include 'db_connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - BloomScape</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
  
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      color:  #212529;
      background-color: #f8f9fa;
      overflow-x: hidden;
    }

    /* Background and effect */
    .parallax-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      overflow: hidden;
    }

    .parallax-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.7;
    }

   /* Navigation */
    .navbar {
      display: flex;
      justify-content: space-between;
      background-color: #1b5e20;
      padding: 20px 5%;
      color: white;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 30px;
    }

    .nav-links li a {
      color:white;
      text-decoration: none;
      font-weight: 500;
      font-size: 18px;
      transition: all 0.3s ease;
      padding: 5px 10px;
      border-radius: 4px;
    }

    .nav-links li a:hover {
      background-color: rgba(255,255,255,0.2);
    }

    .logo {
      font-size: 28px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo i {
      color:  #a5d6a7;
    }

    /* Hamburger menu */
    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }

    /* Buttons */
    .btn {
      display: inline-block;
      padding: 12px 30px;
      background-color: #2E8B57;
      color:#ffffff;
      text-decoration: none;
      border-radius: 30px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      font-size: 1rem;
    }

    .btn:hover {
      background-color: #1F6B3D;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    /* Main content  */
    .main-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 100px 20px;
    }

    /* Sections */
    .section {
      margin-bottom: 80px;
      background: rgba(255, 255, 255, 0.9);
      padding: 50px;
      border-radius: 15px;
      box-shadow: #1F6B3D;
      position: relative;
      overflow: hidden;
    }

    .section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, #2E8B57, #76C893, #FFD166);
    }

    .section-title {
      text-align: center;
      margin-bottom: 40px;
      color: #1F6B3D;
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      position: relative;
    }

    .section-title::after {
      content: '';
      display: block;
      width: 80px;
      height: 4px;
      background: #FFD166;
      margin: 15px auto;
      border-radius: 2px;
    }

    /* Our Story Section */
    .our-story {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 40px;
    }

    .story-text {
      flex: 1;
      min-width: 300px;
    }

    .story-text p {
      font-size: 1.1rem;
      line-height: 1.8;
      margin-bottom: 20px;
    }

    .story-image {
      flex: 1;
      min-width: 300px;
      text-align: center;
      position: relative;
    }

    .story-image img {
      width: 100%;
      max-width: 500px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
    }

    .story-image:hover img {
      transform: scale(1.02);
    }

    /* Mission & Vision */
    .mission-vision {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .mission-vision .box {
      flex: 1;
      min-width: 300px;
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 30px;
      border-radius: 15px;
      text-align: center;
      box-shadow:  0 4px 20px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      border: 1px solid rgba(0, 0, 0, 0.05);
      position: relative;
      overflow: hidden;
    }

    .mission-vision .box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: #2E8B57;
    }

    .mission-vision .box h2 {
      color: #1F6B3D;
      margin-bottom: 20px;
      font-family: 'Playfair Display', serif;
    }

    .mission-vision .box p {
      font-size: 1.1rem;
      line-height: 1.7;
    }

    .mission-vision .box:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    /* Why Choose Us */
    .why-choose-us {
      text-align: center;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 50px;
    }

    .feature-card {
      background: #ffffff;
      padding: 40px 25px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background:#76C893;
    }

    .feature-icon {
      width: 80px;
      height: 80px;
      background: rgba(118, 200, 147, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      color: #2E8B57;
      font-size: 30px;
    }

    .feature-card h3 {
      color: #1F6B3D;
      margin-bottom: 15px;
      font-size: 1.5rem;
    }

    .feature-card p {
      color: #6c757d;
      line-height: 1.7;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    /* Our Team */
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 50px;
    }

    .team-member {
      background: #ffffff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      transition:all 0.3s ease;
      position: relative;
    }

    .team-img {
      width: 100%;
      height: 300px;
      overflow: hidden;
    }

    .team-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: all 0.3s ease;
    }

    .team-info {
      padding: 25px;
      text-align: center;
    }

    .team-info h3 {
      color:  #1F6B3D;
      margin-bottom: 5px;
      font-size: 1.4rem;
    }

    .team-info p {
      color: #6c757d;
      margin-bottom: 15px;
    }

    .social-links {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .social-links a {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      background: rgba(118, 200, 147, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #2E8B57;
      transition: all 0.3s ease;
    }

    .social-links a:hover {
      background: #2E8B57;
      color: #ffffff;
      transform: translateY(-3px);
    }

    .team-member:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .team-member:hover .team-img img {
      transform: scale(1.1);
    }

   /* Footer */
    .footer {
      background-color:  #1b5e20;
      color: white;
      padding: 30px 5% 20px;
    }

    .footer-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(50px, 1fr));
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-logo {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .footer-logo i {
      color: #a5d6a7;
    }

    .footer-about p {
      margin-bottom: 10px;
      color: rgba(255,255,255,0.8);
    }

    .footer-links h3,
    .footer-contact h3 {
      font-size: 1.3rem;
      margin-bottom: 10px;
      color:  #a5d6a7;
    }

    .footer-links ul {
      list-style: none;
    }

    .footer-links li {
      margin-bottom: 6px;
    }

    .footer-links a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .footer-links a:hover {
      color: white;
      padding-left: 5px;
    }

    .contact-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 15px;
      color: rgba(255,255,255,0.8);
    }

    .contact-item i {
      margin-top: 3px;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      padding-top: 10px;
      border-top: 1px solid rgba(255,255,255,0.1);
      color: rgba(255,255,255,0.6);
      font-size: 0.9rem;
    }

    /* Animations */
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

    .animate {
      opacity: 0;
      animation: fadeInUp 0.8s ease forwards;
    }

    .delay-1 {
      animation-delay: 0.2s;
    }

    .delay-2 {
      animation-delay: 0.4s;
    }

    .delay-3 {
      animation-delay: 0.6s;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      .main-container {
        padding: 80px 20px;
      }
      
      .section {
        padding: 40px 30px;
      }
    }

    @media (max-width: 768px) {
      .nav-links {
        display: none;
        position: absolute;
        top: 80px;
        left: 0;
        right: 0;
        background-color: #1F6B3D;
        flex-direction: column;
        align-items: center;
        padding: 20px 0;
        gap: 15px;
      }
      
      .nav-links.active {
        display: flex;
      }
      
      .hamburger {
        display: block;
      }
      
      .section-title {
        font-size: 2rem;
      }
      
      .mission-vision .box,
      .feature-card {
        min-width: 100%;
      }
    }

    @media (max-width: 576px) {
      .main-container {
        padding: 60px 15px;
      }
      
      .section {
        padding: 30px 20px;
      }
      
      .section-title {
        font-size: 1.8rem;
      }
      
      .story-text,
      .story-image {
        min-width: 100%;
      }
    }
  </style>
</head>
<body>
  <!-- Parallax Background -->
  <div class="parallax-bg">
    <img src="456.webp" alt="Nature Background">
  </div>
  <!-- Navigation Bar -->
  <header>
    <nav class="navbar">
      <div class="logo">
        <i class="fas fa-leaf"></i>
        <span>BloomScape</span>
      </div>
      <ul class="nav-links" id="navLinks">
        <li><a href="home.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="Portfolio.php">Portfolio</a></li>
        <li><a href="meetTeam.php">Meet Our Team</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php" class="btn">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php" class="btn">Login</a></li>
        <?php endif; ?>
      </ul>
      <div class="hamburger" id="hamburger">
        <i class="fas fa-bars"></i>
      </div>
    </nav>
  </header>

  <!-- Main Content -->
  <div class="main-container">
    <!-- Our Story Section -->
    <section class="section animate">
      <h1 class="section-title">Our Story</h1>
      <div class="our-story">
        <div class="story-text">
          <p>BloomScape was founded in 2015 with a simple mission: to transform outdoor spaces into breathtaking, sustainable environments that connect people with nature. What began as a small team of passionate horticulturists has grown into Sri Lanka's premier garden design company.</p>
          <p>Our journey started in the heart of Colombo, where we designed our first rooftop garden. Today, we've created over 500 unique spaces across the island, each reflecting our commitment to ecological balance and aesthetic excellence.</p>
          <p>We believe that great design grows from understanding both the land and the people who inhabit it. Every project we undertake is a collaboration between our expert team and our valued clients.</p>
        </div>
        <div class="story-image">
          <img src="IJ.jpg" alt="Our Team Working">
        </div>
      </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="section animate delay-1">
      <h1 class="section-title">Mission & Vision</h1>
      <div class="mission-vision">
        <div class="box">
          <h2>Our Mission</h2>
          <p>To design beautiful, eco-friendly gardens that enhance lifestyles and promote well-being through nature. We combine innovative design with sustainable practices to create spaces that thrive for generations.</p>
        </div>
        <div class="box">
          <h2>Our Vision</h2>
          <p>To be the leading garden design company recognized for creativity, sustainability, and client satisfaction. We aim to transform urban landscapes across Asia into green, livable spaces.</p>
        </div>
      </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="section animate delay-2">
      <h1 class="section-title">Why Choose BloomScape?</h1>
      <div class="why-choose-us">
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-user-tie"></i>
            </div>
            <h3>Expert Team</h3>
            <p>Our certified landscape architects and horticulturists bring over 50 years of combined experience to every project.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-paint-brush"></i>
            </div>
            <h3>Creative Designs</h3>
            <p>We blend artistic vision with technical expertise to create unique, personalized outdoor spaces.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-leaf"></i>
            </div>
            <h3>Eco-Friendly</h3>
            <p>Sustainable practices guide every decision, from plant selection to water management systems.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-heart"></i>
            </div>
            <h3>Client Satisfaction</h3>
            <p>With a 98% satisfaction rate, we're committed to exceeding expectations at every turn.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Team Section -->
    <section class="section animate delay-3">
      <h1 class="section-title">Meet Our Team</h1>
      <div class="team-grid">
        <div class="team-member">
          <div class="team-img">
            <img src="people3.jpg" alt="John Doe">
          </div>
          <div class="team-info">
            <h3>Sanath Fernando</h3>
            <p>Urban Garden Specialist</p>
            <div class="social-links">
          
              <a href="meetTeam.php"><i class="fas fa-envelope"></i></a>
            </div>
          </div>
        </div>
        <div class="team-member">
          <div class="team-img">
            <img src="people6.jpg" alt="Jane Smith">
          </div>
          <div class="team-info">
            <h3>Nimali Perera</h3>
            <p>Lead Landscape Architect</p>
            <div class="social-links">
         
              <a href="meetTeam.php"><i class="fas fa-envelope"></i></a>
            </div>
          </div>
        </div>
        <div class="team-member">
          <div class="team-img">
            <img src="people2.webp" alt="Mike Johnson">
          </div>
          <div class="team-info">
            <h3>Dinesh Rathnayake</h3>
            <p>3D Design Specialist</p>
            <div class="social-links">
              <a href="meetTeam.php"><i class="fas fa-envelope"></i></a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-about">
        <div class="footer-logo">
          <i class="fas fa-leaf"></i>
          <span>BloomScape</span>
        </div>
        <p>Connecting clients with landscape engineers to create beautiful, functional outdoor spaces across Sri Lanka.</p>
        
      </div>
      
      <div class="footer-links">
        <h3>Quick Links</h3>
        <ul>
          <li><a href="home.php">Home</a></li>
          <li><a href="aboutus.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="Portfolio.php">Portfolio</a></li>
          <li><a href="meetTeam.php">Meet Our Team</a></li>
        </ul>
      </div>
      
      <div class="footer-links">
        <h3>Services</h3>
        <ul>
          <li><a href="services.php">Garden Design</a></li>
          <li><a href="services.php">Landscape Planning</a></li>
          <li><a href="services.php">3D Visualization</a></li>
          <li><a href="services.php">Plant Selection</a></li>
          <li><a href="services.php">Maintenance Plans</a></li>
        </ul>
      </div>
      
      <div class="footer-contact">
        <h3>Contact Us</h3>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>123 Garden Lane, Colombo 05, Sri Lanka</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-phone-alt"></i>
          <span>+94 76 031 9773</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <span>team@bloomscape.lk</span>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2025 BloomScape. All rights reserved</p>
    </div>
  </footer>


  <script>
    // Mobile Navigation Toggle
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });

    // Scroll Animation
    const animateElements = document.querySelectorAll('.animate');
    
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.1 });

    animateElements.forEach(element => {
      observer.observe(element);
    });

    // Parallax Effect
    window.addEventListener('scroll', function() {
      const parallaxBg = document.querySelector('.parallax-bg img');
      const scrollPosition = window.pageYOffset;
      parallaxBg.style.transform = 'translateY(' + scrollPosition * 0.5 + 'px)';
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
          window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: 'smooth'
          });
          
          // Close mobile menu if open
          if (navLinks.classList.contains('active')) {
            navLinks.classList.remove('active');
          }
        }
      });
    });
  </script>
</body>
</html>
