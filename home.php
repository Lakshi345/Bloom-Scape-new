<?php include 'db_connection.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>BloomScape - Garden Design Platform</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <style>

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      scroll-behavior: smooth;
      font-family: 'Poppins', sans-serif;
      color:  #333;
      line-height: 1.6;
    }

    h1, h2, h3 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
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
      transition:  all 0.3s ease;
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

    /* Hero Section */
    .hero {
      width: 100%;
      height: 100vh;
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.4)), 
                  url('cover1.avif') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      padding: 0 20px;
    }

    .hero-content {
      max-width: 800px;
      animation: fadeIn 1.5s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 20px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }

    /* About Section */
    .about-section {
      padding: 100px 5%;
      background-color: #f9f9f9;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .about-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      gap: 50px;
      margin-top: 50px;
    }

    .about-text {
      flex: 1;
      max-width: 600px;
    }

    .about-text h2 {
      color:#1b5e20;
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .about-text p {
      margin-bottom: 20px;
      font-size: 1.1rem;
    }

    .about-image {
      flex: 1;
      position: relative;
      min-height: 400px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .about-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition:  all 0.3s ease;
    }

    .about-image:hover img {
      transform: scale(1.03);
    }

    /* How It Works Section */
    .process-section {
      padding: 100px 5%;
      background-color: white;
      text-align: center;
    }

    .process-section h2 {
      color:  #1b5e20;
      font-size: 2.5rem;
      margin-bottom: 60px;
    }

    .process-steps {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .process-step {
      flex: 1;
      min-width: 250px;
      max-width: 300px;
      padding: 30px;
      background-color: #f9f9f9;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition:all 0.3s ease;
    }

    .process-step:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .step-number {
      width: 50px;
      height: 50px;
      background-color:#2e7d32;
      color: white;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 1.5rem;
      font-weight: bold;
      margin: 0 auto 20px;
    }

    .process-step h3 {
      color:  #1b5e20;
      margin-bottom: 15px;
    }

    /* Gallery Section */
    .gallery-section {
      background: linear-gradient(to bottom, #f9f9f9, #e8f5e9);
      padding: 100px 5%;
      text-align: center;
    }

    .section-title {
      color:  #1b5e20;
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .section-subtitle {
      color:  #333;
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto 50px;
    }

    .filter-buttons {
      margin-bottom: 40px;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
    }

    .filter-btn {
      padding: 10px 20px;
      border: 2px solid #2e7d32;
      background-color: transparent;
      color: #2e7d32;
      cursor: pointer;
      border-radius: 30px;
      font-weight: 500;
      transition:all 0.3s ease;
    }

    .filter-btn:hover,
    .filter-btn.active {
      background-color: #2e7d32;
      color: white;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 25px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .gallery-item {
      position: relative;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      aspect-ratio: 4/3;
    }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: all 0.3s ease;
    }

    .gallery-item:hover img {
      transform: scale(1.05);
    }

    .gallery-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
      color: white;
      padding: 20px;
      opacity: 0;
      transition: all 0.3s ease;
    }

    .gallery-item:hover .gallery-overlay {
      opacity: 1;
    }

    .gallery-overlay h3 {
      margin-bottom: 5px;
    }

    /* CTA Section */
    .cta-section {
      padding: 100px 5%;
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                  url('efg.jpg') no-repeat center center/cover;
      color: white;
      text-align: center;
    }

    .cta-content {
      max-width: 800px;
      margin: 0 auto;
    }

    .cta-content h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .cta-content p {
      font-size: 1.1rem;
      margin-bottom: 30px;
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
      background-color: #1b5e20;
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
      color:#1b5e20;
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

    /* Responsive Design */
    @media (max-width: 992px) {
      .hero h1 {
        font-size: 2.8rem;
      }
      
      .about-content {
        flex-direction: column;
      }
      
      .about-text {
        order: 1;
      }
    }

    @media (max-width: 768px) {
      .nav-links {
        display: none;
        position: absolute;
        top: 80px;
        left: 0;
        right: 0;
        background-color:#1b5e20;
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
      
      .hero h1 {
        font-size: 2.2rem;
      }
      
      .btn {
        padding: 10px 20px;
      }
    }

    @media (max-width: 576px) {
      .hero h1 {
        font-size: 1.8rem;
      }
      
      .hero p {
        font-size: 1rem;
      }
      
      .filter-buttons {
        flex-direction: column;
        align-items: center;
      }
      
      .btn-outline {
        margin-left: 0;
        margin-top: 15px;
      }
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
        <li>
          <a href="clients.php" class="btn" style="background:#2e7d32;color:#fff;" onclick="window.location.href='clients.php'; return false;"><i class="fas fa-user"></i> </a>
        </li>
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

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Design Your Dream Garden</h1>
      <p>Connect with expert landscape engineers to bring your outdoor vision to life. Collaborate, create, and cultivate your perfect space.</p>
      <div class="hero-buttons">
        <a href="login.php" class="btn">Get Started</a>
        <a href="Portfolio.php" class="btn btn-outline">View Projects</a>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section">
    <h2 class="section-title">About BloomScape</h2>
    <p class="section-subtitle">Bridging the gap between clients and landscape engineers</p>
    
    <div class="about-content">
      <div class="about-text">
        <h2>Your Vision, Our Expertise</h2>
        <p>BloomScape is a collaborative platform where clients and landscape engineers come together to create beautiful outdoor spaces. Whether you're looking for a small garden makeover or a complete landscape redesign, our platform connects you with the right professionals.</p>
        <p>Browse through our portfolio of completed projects for inspiration, then work directly with engineers to bring your unique vision to life. Our interactive process ensures your garden reflects your personality and meets your practical needs.</p>
        <a href="aboutus.php" class="btn">Learn More</a>
      </div>
      
      <div class="about-image">
        <img src="our vision 2.jpg" alt="Beautiful garden design">
      </div>
    </div>
  </section>

  <!-- How It Works Section -->
  <section class="process-section">
    <h2>How BloomScape Works</h2>
    
    <div class="process-steps">
      <div class="process-step">
        <div class="step-number">1</div>
        <h3>Submit Your Vision</h3>
        <p>Share your garden ideas, preferences, and requirements through our easy-to-use platform.</p>
      </div>
      
      <div class="process-step">
        <div class="step-number">2</div>
        <h3>Connect with Engineers</h3>
        <p>We match you with qualified landscape engineers who specialize in your type of project.</p>
      </div>
      
      <div class="process-step">
        <div class="step-number">3</div>
        <h3>Collaborate & Design</h3>
        <p>Work together to refine the design, incorporating your feedback at every step.</p>
      </div>
      
      <div class="process-step">
        <div class="step-number">4</div>
        <h3>Bring It to Life</h3>
        <p>Watch your dream garden become reality with our network of trusted professionals.</p>
      </div>
    </div>
  </section>

  <!-- Gallery Section -->
  <section class="gallery-section">
    <h2 class="section-title">Our Portfolio</h2>
    <p class="section-subtitle">Explore our collection of completed garden designs for inspiration</p>
    
    <div class="filter-buttons">
      <button class="filter-btn active" data-category="all">All Projects</button>
      <button class="filter-btn" data-category="residential">Residential</button>
      <button class="filter-btn" data-category="commercial">Commercial</button>
      <button class="filter-btn" data-category="sustainable">Sustainable</button>
      <button class="filter-btn" data-category="small-space">Small Space</button>
    </div>
    
    <div class="gallery-grid">
      <div class="gallery-item" data-category="residential">
        <img src="luxury1.jpeg">
        <div class="gallery-overlay">
          <h3>Luxury Urban Garden</h3>
          <p>Kandy, Sri Lanka</p>
        </div>
      </div>
      
      <div class="gallery-item" data-category="commercial">
        <img src="rooftop1.jpg" alt="Commercial landscape">
        <div class="gallery-overlay">
          <h3>Smart Rooftop Escape</h3>
          <p>Colombo, Sri Lanka</p>
        </div>
      </div>
      
      <div class="gallery-item" data-category="sustainable">
        <img src="edible1.jpg" alt="Eco-friendly garden">
        <div class="gallery-overlay">
          <h3>Urban Edible Garden</h3>
          <p>Badulla, Sri Lanka</p>
        </div>
      </div>
      
      <div class="gallery-item" data-category="small-space">
        <img src="store1.jpg" alt="Small balcony garden">
        <div class="gallery-overlay">
          <h3>Storefront Greenery</h3>
          <p>Negombo, Sri Lanka</p>
        </div>
      </div>
      
      <div class="gallery-item" data-category="residential">
        <img src="balcony1.jpg" alt="Traditional garden">
        <div class="gallery-overlay">
          <h3>Vertical Balcony Oasis</h3>
          <p>Colombo, Sri Lanka</p>
        </div>
      </div>
      
      <div class="gallery-item" data-category="sustainable">
        <img src="tiny1.jpg" alt="Water-efficient garden">
        <div class="gallery-overlay">
          <h3>Tiny Courtyard Makeover</h3>
          <p>Ratnapura, Sri Lanka</p>
        </div>
      </div>
    </div>
    
    <a href="Portfolio.php" class="btn" style="margin-top: 50px;">View Full Portfolio</a>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="cta-content">
      <h2>Ready to Create Your Dream Garden?</h2>
      <p>Join BloomScape today and connect with the best landscape engineers in Sri Lanka. Whether you have a clear vision or need inspiration, we're here to help.</p>
      <a href="login.php" class="btn">Get a Consultation</a>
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
      <p>&copy; 2025 BloomScape. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Mobile Navigation Toggle
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
    
    // Gallery Filtering
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Remove active class from all buttons
        filterBtns.forEach(b => b.classList.remove('active'));
        // Add active class to clicked button
        btn.classList.add('active');
        
        const category = btn.getAttribute('data-category');
        
        // Filter gallery items
        galleryItems.forEach(item => {
          if (category === 'all' || item.getAttribute('data-category') === category) {
            item.style.display = 'block';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });
    
    // Smooth scrolling for navigation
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
          navLinks.classList.remove('active');
        }
      });
    });
  </script>
</body>
</html>
