<?php include 'db_connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Native & Eco-Friendly Oasis | BloomScape</title>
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
      color:  #333;
      line-height: 1.6;
      background-color: #f9f9f9;
    }

    h1, h2, h3, h4 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      color:#1b5e20;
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
      color: #2e7d32;
    }

    /* Hamburger menu for mobile */
    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }

    /* Project Hero Section */
    .project-hero {
      background: linear-gradient(135deg, rgba(46, 125, 50, 0.8), rgba(27, 94, 32, 0.8));
      color: white;
      padding: 100px 5% 80px;
      text-align: center;
    }

    .project-hero h1 {
      font-size: 2.8rem;
      margin-bottom: 15px;
      color: white;
    }

    .project-meta {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .meta-item i {
      color:  #a5d6a7;
    }

    /* Project Gallery */
    .project-gallery {
      max-width: 1200px;
      margin: 50px auto;
      padding: 0 20px;
    }

    .main-image {
      width: 100%;
      height: 500px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .thumbnail-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      gap: 15px;
    }

    .thumbnail {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .thumbnail:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* Project Details */
    .project-details-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px 60px;
      display: grid;
      grid-template-columns: 1fr 350px;
      gap: 40px;
    }

    @media (max-width: 992px) {
      .project-details-container {
        grid-template-columns: 1fr;
      }
    }

    .project-description {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .project-description h2 {
      margin-bottom: 20px;
      color: #1b5e20;
    }

    .project-description p {
      margin-bottom: 20px;
    }

    .features-list {
      margin: 25px 0;
    }

    .features-list li {
      margin-bottom: 12px;
      position: relative;
      padding-left: 30px;
    }

    .features-list li:before {
      content: '\f00c';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      position: absolute;
      left: 0;
      color:  #4caf50;
    }

    /* Project Sidebar */
    .project-sidebar {
      position: sticky;
      top: 100px;
      align-self: start;
    }

    .project-info-card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.05);
      margin-bottom: 30px;
    }

    .info-item {
      margin-bottom: 15px;
      padding-bottom: 15px;
      border-bottom: 1px solid #eee;
    }

    .info-item:last-child {
      margin-bottom: 0;
      padding-bottom: 0;
      border-bottom: none;
    }

    .info-label {
      font-weight: 500;
      color: #666;
      margin-bottom: 5px;
      display: block;
    }

    .info-value {
      font-weight: 600;
      color:  #1b5e20;
    }

    .engineer-card {
      display: flex;
      align-items: center;
      gap: 15px;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .engineer-avatar {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      overflow: hidden;
      border: 3px solid #a5d6a7;
    }

    .engineer-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .engineer-info h4 {
      margin-bottom: 5px;
    }

    .engineer-info p {
      color: #666;
      font-size: 0.9rem;
    }

    /* Similar Projects */
    .similar-projects {
      max-width: 1200px;
      margin: 0 auto 60px;
      padding: 0 20px;
    }

    .similar-projects h2 {
      text-align: center;
      margin-bottom: 40px;
      position: relative;
    }

    .similar-projects h2:after {
      content: '';
      display: block;
      width: 80px;
      height: 4px;
      background-color: #4caf50;
      margin: 15px auto 0;
    }

    .similar-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 25px;
    }

    .similar-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      transition:all 0.3s ease;
    }

    .similar-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }

    .similar-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .similar-card-content {
      padding: 20px;
    }

    .similar-card h4 {
      margin-bottom: 10px;
    }

    .similar-card p {
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    /* Buttons */
    .btn {
      display: inline-block;
      padding: 12px 25px;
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
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-outline {
      background-color: transparent;
      border: 2px solid #2e7d32;
      color: #2e7d32;
    }

    .btn-outline:hover {
      background-color:#2e7d32;
      color: white;
    }

    /* Footer */
    .footer {
      background-color:#1b5e20;
      color: white;
      padding: 60px 5% 30px;
    }

    .footer-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-logo {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .footer-logo i {
      color: #a5d6a7;
    }

    .footer-about p {
      margin-bottom: 20px;
      color: rgba(255,255,255,0.8);
    }

    .social-links {
      display: flex;
      gap: 15px;
    }

    .social-links a {
      color: white;
      font-size: 20px;
      transition: all 0.3s ease;
    }

    .social-links a:hover {
      color: #a5d6a7;
    }

    .footer-links h3,
    .footer-contact h3 {
      font-size: 1.3rem;
      margin-bottom: 20px;
      color: #a5d6a7;
    }

    .footer-links ul {
      list-style: none;
    }

    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition:all 0.3s ease;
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
      margin-top: 60px;
      padding-top: 20px;
      border-top: 1px solid rgba(255,255,255,0.1);
      color: rgba(255,255,255,0.6);
      font-size: 0.9rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .nav-links {
        display: none;
        position: absolute;
        top: 80px;
        left: 0;
        right: 0;
        background-color:  #1b5e20;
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
      
      .project-hero h1 {
        font-size: 2.2rem;
      }
      
      .main-image {
        height: 350px;
      }
    }

    @media (max-width: 576px) {
      .project-hero h1 {
        font-size: 1.8rem;
      }
      
      .meta-item {
        flex-basis: 100%;
        justify-content: center;
      }
      
      .main-image {
        height: 250px;
      }
    }
  </style>
</head>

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
        <li><a href="login.php" class="btn">Login</a></li>
      </ul>
      <div class="hamburger" id="hamburger">
        <i class="fas fa-bars"></i>
      </div>
    </nav>
  </header>

  <!-- Project Hero Section -->
  <section class="project-hero">
    <h1>Native & Eco-Friendly Oasis</h1>
    <p>Kandy, Sri Lanka</p>
    
    <div class="project-meta">
      <div class="meta-item">
        <i class="fas fa-tag"></i>
        <span>Sustainable Design</span>
      </div>
      <div class="meta-item">
        <i class="fas fa-calendar-alt"></i>
        <span>Completed: May 2024</span>
      </div>
      <div class="meta-item">
        <i class="fas fa-expand"></i>
        <span>Area: 1,500 sq ft</span>
      </div>
      <div class="meta-item">
        <i class="fas fa-clock"></i>
        <span>Duration: 15 weeks</span>
      </div>
    </div>
  </section>

  <!-- Project Gallery -->
  <section class="project-gallery">
    <img src="native1.jpg" alt="Main project image showing native plants" class="main-image" id="mainImage">
    
    <div class="thumbnail-grid">
      <img src="native2.webp" alt="Thumbnail 1 - closeup of native flowers" class="thumbnail" onclick="changeMainImage(this)">
      <img src="native3.jpg" alt="Thumbnail 2 - garden overview" class="thumbnail" onclick="changeMainImage(this)">
      <img src="native4.jpg" alt="Thumbnail 3 - wildlife in garden" class="thumbnail" onclick="changeMainImage(this)">
      <img src="native5.jpg" alt="Thumbnail 4 - sustainable features" class="thumbnail" onclick="changeMainImage(this)">
      <img src="native6.jpg" alt="Thumbnail 5 - before/after comparison" class="thumbnail" onclick="changeMainImage(this)">
    </div>
  </section>

  <!-- Project Details -->
  <div class="project-details-container">
    <div class="project-description">
      <h2>Project Overview</h2>
      <p>This sustainable garden in Kandy showcases how native plants and eco-friendly practices can create a beautiful, low-maintenance outdoor space. Designed for a private residence, the garden now serves as a habitat for local wildlife while requiring minimal water and no chemical treatments.</p>
      
      <div style="margin: 20px 0;">
        <span class="eco-badge"><i class="fas fa-recycle"></i> 100% Native Plants</span>
        <span class="eco-badge"><i class="fas fa-tint"></i> Water-Wise</span>
        <span class="eco-badge"><i class="fas fa-leaf"></i> Chemical-Free</span>
        <span class="eco-badge"><i class="fas fa-bug"></i> Wildlife Friendly</span>
      </div>
      
      <h3>Design Features</h3>
      <ul class="features-list">
        <li>Exclusively native Sri Lankan plant species selected for resilience</li>
        <li>Organic mulch and composting system for natural fertilization</li>
        <li>Rainwater harvesting with storage tanks for irrigation</li>
        <li>Pollinator-friendly flowers to support local bee populations</li>
        <li>Natural pest control through companion planting</li>
        <li>Drought-resistant ground covers to reduce water needs</li>
        <li>Upcycled materials used for garden borders and pathways</li>
      </ul>
      
      <h3>Sustainable Practices</h3>
      <p>This project demonstrates our commitment to environmentally responsible landscaping. We avoided all synthetic chemicals, used locally-sourced materials, and implemented water conservation techniques. The result is a thriving ecosystem that reduces the property's environmental footprint while providing year-round beauty with minimal maintenance.</p>
      
      <div style="margin-top: 40px;">
        <a href="login.php" class="btn">Start Your Eco Project</a>
        <a href="Portfolio.php" class="btn btn-outline">View All Projects</a>
      </div>
    </div>
    
     <div class="project-sidebar">
      <div class="project-info-card">
        <h3>Project Details</h3>
        <div class="info-item">
          <span class="info-label">Category</span>
          <span class="info-value">Native & Eco-Friendly Oasis</span>
        </div>
        <div class="info-item">
          <span class="info-label">Location</span>
          <span class="info-value">Kandy, Sri Lanka</span>
        </div>
        <div class="info-item">
          <span class="info-label">Area</span>
          <span class="info-value">1,500 square feet</span>
        </div>
        <div class="info-item">
          <span class="info-label">Duration</span>
          <span class="info-value">15 weeks</span>
        </div>
        <div class="info-item">
          <span class="info-label">Budget</span>
          <span class="info-value">LKR 400,000</span>
        </div>
        <div class="info-item">
          <span class="info-label">Client Name</span>
          <span class="info-value">Shehani Fernando</span>
        </div>
        <div class="info-item">
          <span class="info-label">Service</span>
          <span class="info-value">Planting Design</span>
        </div>

      </div>
      
      <div class="engineer-card">
        <div class="engineer-avatar">
          <img src="people5.jpg">
        </div>
        <div class="engineer-info">
          <h3>Engineer 4</h3>
          <h4>Romesh Wijenayake </h4>
          <p>Plant & Soil Expert</p>
          
        </div>
      </div>
    </div>
  </div>

  <!-- Similar Projects -->
  <section class="similar-projects">
    <h2>Similar Eco Projects</h2>
    
    <div class="similar-grid">
      <div class="similar-card">
        <img src="edible1.jpg" alt="Similar project 1">
        <div class="similar-card-content">
          <h4>Urban Edible Landscape</h4>
          <p>A productive garden in Badulla that provides fresh produce while being aesthetically pleasing.</p>
          <a href="projectdetails3.php" class="btn" style="padding: 8px 15px; font-size: 0.9rem;">View Project</a>
        </div>
      </div>
      
      <div class="similar-card">
        <img src="balcony1.jpg" alt="Similar project 2">
        <div class="similar-card-content">
          <h4>Vertical Balcony Oasis</h4>
          <p>Transformed a 50 sq ft balcony into a multifunctional green retreat with storage and dining space.</p>
          <a href="projectdetails6.php" class="btn" style="padding: 8px 15px; font-size: 0.9rem;">View Project</a>
        </div>
      </div>
      
      <div class="similar-card">
        <img src="store1.jpg" alt="Similar project 3">
        <div class="similar-card-content">
          <h4>Storefront Greenery</h4>
          <p>A welcoming green facade for a boutique in Galle that changes with the seasons.</p>
          <a href="projectdetails7.php" class="btn" style="padding: 8px 15px; font-size: 0.9rem;">View Project</a>
        </div>
      </div>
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
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-pinterest-p"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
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
    
    // Image gallery functionality
    function changeMainImage(thumbnail) {
      const mainImage = document.getElementById('mainImage');
      mainImage.src = thumbnail.src;
      mainImage.alt = thumbnail.alt;
    }
    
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
