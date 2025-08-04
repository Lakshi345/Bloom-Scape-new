<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php include 'db_connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <title>Our Services</title>
  <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* body */
body {
  font-family: 'Poppins', sans-serif;
  color: #2e3b2f;
  background-color: #f9f9f9;
  line-height: 1.6;
} 

 /* Navigation */
    .navbar {
      display: flex;
      justify-content: space-between;
      background-color:  #1b5e20;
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
      color: white;
      text-decoration: none;
      font-weight: 500;
      font-size: 18px;
      transition:all 0.3s ease;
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
      color:#a5d6a7;
    }

      /* Hamburger menu for mobile */
    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }

 /* Buttons */
    .btn {
      display: inline-block;
      padding: 12px 30px;
      background-color: #2e7d32;
      color: white;
      text-decoration: none;
      border-radius: 30px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      font-size: 1rem;
    }

    .btn:hover {
      background-color:  #1b5e20;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-outline {
      background-color: transparent;
      border: 2px solid white;
      margin-left: 15px;
    }

    .btn-outline:hover {
      background-color: white;
      color:  #1b5e20;
    }

.hero {
  background: url('mno.jpg') no-repeat center center/cover;
  height: 80vh;
  position: relative;
}

.overlay {
  background: rgba(0, 0, 0, 0.5);
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.animated-title {
  font-size: 50px;
  text-align: center;
  color: #ffffff;
  text-shadow: 0 0 10px #fafcfb, 0 0 20px #f4f7f6, 0 0 30px #eef0ef;
  font-family: 'Poppins', sans-serif;
  margin-bottom: 50px;
  position: relative;
  animation: glowFade 3s ease-in-out infinite;
  letter-spacing: 2px;
}

@keyframes glowFade {
  0% {
    text-shadow: 0 0 5px #4dfa08, 0 0 10px #0dfa2d, 0 0 15px #3cf105;
    transform: scale(1);
  }
  50% {
    text-shadow: 0 0 20px #0af774, 0 0 30px #00ff2a, 0 0 40px #05fa6b;
    transform: scale(1.05);
  }
  60% {
    text-shadow: 0 0 5px #06fa43, 0 0 10px #0af57f, 0 0 15px #07dd23;
    transform: scale(1);
  }
}

.hero-subtitle {
  color: #e0f7fa;
  font-size: 22px;
  margin-top: 10px;
}
 .services-section {
      padding: 60px 20px;
      text-align: center;
    }

    .section-title {
      font-size: 36px;
      margin-bottom: 40px;
      color: #1b5e20;
      text-shadow: 1px 1px 3px #81c784;
    }

    .service-block {
      margin-bottom: 80px;
      text-align: left;
    }

    .service-title {
      font-size: 28px;
      color: #2e7d32;
      margin-bottom: 25px;
      border-left: 6px solid #66bb6a;
      padding-left: 15px;
    }

    .sub-services-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .sub-service {
      background: #e8f5e9;
      border-radius: 12px;
      width: 280px;
      padding: 15px;
      text-align: left;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .sub-service:hover {
      transform: translateY(-5px);
      background: #c8e6c9;
    }

    .sub-service img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .sub-service h3 {
      font-size: 18px;
      color: #2e7d32;
      margin-bottom: 8px;
    }

    .sub-service p {
      font-size: 14px;
      color: #4e6e50;
    }


/* Section Styling */
.pricing-booking-section {
  display: flex;
  justify-content: space-between;
  gap: 70px;
  padding: 80px 10%;
  background: linear-gradient(to right, #f0f4f8, #ffffff);
  animation: fadeIn 1s ease-in;
  flex-wrap: wrap;
}

/* Clean Section Styling */
.pricing-booking-clean {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 80px 10%;
  background: linear-gradient(to right, #ffffff, #f9f9f9);
  flex-wrap: wrap;
  animation: fadeIn 1s ease-in-out;
}

/* Pricing Section - Left */
.pricing-clean {
  flex: 1;
  max-width: 55%;
}

.pricing-clean h2 {
  font-size: 32px;
  color: #1e3932;
  margin-bottom: 20px;
}

.pricing-clean ul {
  list-style-type: none;
  padding: 0;
  font-size: 18px;
  line-height: 2;
  color: #444;
}

.pricing-clean li {
  margin-bottom: 10px;
}

.pricing-clean span {
  color: #388E3C;
  font-weight: bold;
  margin-left: 10px;
}

/* Booking Section - Right */
.booking-clean {
  flex: 1;
  max-width: 40%;
  text-align: center;
}

.booking-clean h2 {
  font-size: 28px;
  color: #2e7d32;
  margin-bottom: 10px;
}

.booking-clean p {
  font-size: 16px;
  color: #555;
  margin-bottom: 25px;
}

.book-now-btn {
  display: inline-block;
  padding: 12px 28px;
  background-color: #4CAF50;
  color: #fff;
  font-size: 16px;
  font-weight: bold;
  border-radius: 50px;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

.book-now-btn:hover {
  background-color: #388E3C;
  transform: scale(1.05);
}

/* Fade animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 768px) {
  .pricing-booking-clean {
    flex-direction: column;
    text-align: center;
  }

  .pricing-clean,
  .booking-clean {
    max-width: 100%;
    margin-bottom: 30px;
  }
  .nav-links {
        display: none;
        position: absolute;
        top: 80px;
        left: 0;
        right: 0;
        background-color: #1b5e20;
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

  </style>
</head>

<body>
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
  <section class="hero">
    <div class="overlay">
    <h1 class="animated-title">Our Premium Services</h1>
      <p class="hero-subtitle">Bringing nature into your life beautifully</p>
    </div>
  </section>


<!-- Services -->
  <section class="services-section">
    <h1 class="section-title">What We Offer</h1>

    <!-- Service 1 -->
    <div class="service-block">
      <h2 class="service-title">Landscape Planning & Design</h2>
      <div class="sub-services-row">
        <div class="sub-service">
          <img src="site analysis.jpg" alt="Site Analysis">
          <h3>Site Analysis</h3>
          <p>We examine your land's features to design the most efficient garden plan.</p>
        </div>
        <div class="sub-service">
          <img src="layout planning.jpg" alt="Layout Planning">
          <h3>Layout Planning</h3>
          <p>Strategic garden layout plans including hardscapes and softscapes.</p>
        </div>
        <div class="sub-service">
          <img src="theme selection.jpg" alt="Theme Selection">
          <h3>Theme Selection</h3>
          <p>Choose from formal, informal, tropical or modern themes.</p>
        </div>
        <div class="sub-service">
          <img src="outdoor spaces.jpg" alt="Irrigation and Lighting">
          <h3>Outdoor Living Spaces</h3>
          <p>Designing decks and seating areas to enhanceyour garden's usability and comfort.</p>
        </div>
      </div>
    </div>

    <!-- Service 2 -->
    <div class="service-block">
      <h2 class="service-title">3D Garden Modeling</h2>
      <div class="sub-services-row">
        <div class="sub-service">
          <img src="3D visualization.jpg" alt="3D Visualization">
          <h3>3D Visualization</h3>
          <p>Preview your garden in 3D before implementation.</p>
        </div>
        <div class="sub-service">
          <img src="virtual garden tour.jpg" alt="Walkthrough Simulation">
          <h3>virtual Garden Tour</h3>
          <p>Experience your future garden with immersive 360° views before the first plant goes in the soil.</p>
        </div>
        <div class="sub-service">
          <img src="Augmented reality.jpg" alt="Augmented Reality">
          <h3>Augmented Reality</h3>
          <p>See your garden in AR for realistic planning.</p>
        </div>
        <div class="sub-service">
          <img src="plan optimaizing.webp"alt="planOptimization">
          <h3>Plan Optimization</h3>
          <p>Adjust dimensions and placement digitally before starting.</p>
        </div>
      </div>
    </div>

    <!-- Service 3 -->
    <div class="service-block">
      <h2 class="service-title">Plant Selection</h2>
      <div class="sub-services-row">
        <div class="sub-service">
          <img src="soil based.webp" alt="Soil Based Plants">
          <h3>Soil-Based Plants</h3>
          <p>Plants selected based on your garden’s soil and climate.</p>
        </div>
        <div class="sub-service">
          <img src="seasonal plants.webp"alt="Seasonal Plants">
          <h3>Seasonal Plants</h3>
          <p>Choose plants that flourish in seasonal patterns.</p>
        </div>
        <div class="sub-service">
          <img src="medicinal plants.webp" alt="Medicinal Plants">
          <h3>Medicinal Plants</h3>
          <p>Include healing and herbal plants in your garden.</p>
        </div>
        <div class="sub-service">
          <img src="low maintenance.jpeg" alt="Low Maintenance">
          <h3>Low-Maintenance Plants</h3>
          <p>Easy to maintain options for busy lifestyles.</p>
        </div>
      </div>
    </div>

    <!-- Service 4 -->
    <div class="service-block">
      <h2 class="service-title">Consultation & Maintenance</h2>
      <div class="sub-services-row">
        <div class="sub-service">
          <img src="one on one.webp" alt="Consultation">
          <h3>One-on-One Consultation</h3>
          <p>Speak with our experts and plan your dream garden.</p>
        </div>
        <div class="sub-service">
          <img src="regular maintenance.jpeg"Maintenance">
          <h3>Regular Maintenance</h3>
          <p>Weekly or monthly visits to keep your garden healthy.</p>
        </div>
        <div class="sub-service">
          <img src="custom care.jpeg" alt="Custom Care">
          <h3>Custom Care Plans</h3>
          <p>Tailored garden care plans for your needs.</p>
        </div>
        <div class="sub-service">
          <img src="Disease Control.jpg" alt="Pest Control">
          <h3>Pest & Disease Control</h3>
          <p>Ensure plant safety with natural solutions.</p>
        </div>
      </div>
    </div>

  </section>


    
<!-- Pricing and Booking Section -->
<section class="pricing-booking-clean">
  <div class="pricing-clean">
    <h2>Pricing</h2>
    <ul>
      <li><strong>Basic Plan</strong> – Landscape Design Only – <span>$99</span></li>
      <li><strong>Standard Plan</strong> – 3D Design + Plant Selection – <span>$199</span></li>
      <li><strong>Premium Plan</strong> – All Services Included – <span>$299</span></li>
    </ul>
  </div>

  <div class="booking-clean">
    <h2>Book a Consultation</h2>
    <p>Get expert advice tailored to your garden's needs.</p>
    <a href="login.php" class="book-now-btn">Book Now</a>
  </div>
</section>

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
          <?php if (isset($_SESSION['user_id'])): ?>
              <li><a href="logout.php">Logout</a></li>
          <?php endif; ?>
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

  
</body>
</html>