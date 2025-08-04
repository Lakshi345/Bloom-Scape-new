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
  <title>Portfolio | BloomScape Garden Designs</title>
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
      color:  #1b5e20;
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

    /* Hamburger menu for mobile */
    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }

    /* Portfolio Header */
    .portfolio-header {
      background: linear-gradient(135deg, rgba(12, 15, 12, 0.9), rgba(13, 15, 13, 0.801)), 
                  url('456.webp') no-repeat center center/cover;
      color: white;
      padding: 150px 20px 150px;
      text-align: center;
      position: relative;
    }

    .portfolio-header h1 {
      font-size: 3.5rem;
      margin-bottom: 20px;
      color: white;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
      animation: fadeInDown 1s ease;
    }

    .portfolio-header p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto 30px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
      animation: fadeInUp 1s ease;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }


    /* Projects Section */
    .portfolio-projects {
      padding: 80px 5%;
      max-width: 1400px;
      margin: 0 auto;
    }

    .section-title {
      text-align: center;
      font-size: 2.5rem;
      margin-bottom: 60px;
      position: relative;
    }

    .section-title:after {
      content: '';
      display: block;
      width: 80px;
      height: 4px;
      background-color: #4caf50;
      margin: 15px auto 0;
    }

    .project-category {
      margin-bottom: 80px;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .category-title {
      font-size: 2rem;
      margin-bottom: 30px;
      padding-bottom: 10px;
      border-bottom: 2px solid #a5d6a7;
      display: inline-block;
    }

    .project-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 30px;
    }

    .project-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      position: relative;
    }

    .project-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }

    .project-image {
      height: 250px;
      position: relative;
      overflow: hidden;
    }

    .project-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: all 0.3s ease;
    }

    .project-card:hover .project-image img {
      transform: scale(1.05);
    }

    .project-tag {
      position: absolute;
      top: 15px;
      right: 15px;
      background-color: #2e7d32;
      color: white;
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }

    .project-details {
      padding: 25px;
    }

    .project-details h3 {
      font-size: 1.4rem;
      margin-bottom: 15px;
      color:  #1b5e20;
    }

    .project-features {
      list-style: none;
      margin-bottom: 20px;
    }

    .project-features li {
      margin-bottom: 8px;
      position: relative;
      padding-left: 25px;
      font-size: 0.95rem;
    }

    .project-features li:before {
      content: '\f00c';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      position: absolute;
      left: 0;
      color:#4caf50;
    }

    .project-description {
      color: #666;
      font-size: 0.95rem;
      margin-bottom: 20px;
    }

    .project-link {
      display: inline-block;
      padding: 8px 20px;
      background-color:  #2e7d32;
      color: white;
      text-decoration: none;
      border-radius: 30px;
      font-weight: 500;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }

    .project-link:hover {
      background-color: #1b5e20;
      transform: translateY(-2px);
    }

    /* Before & After Section */
    .before-after {
      background: linear-gradient(to bottom, #f9f9f9, #e8f5e9);
      padding: 80px 5%;
      text-align: center;
    }

    .comparison-container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 40px;
      max-width: 1200px;
      margin: 40px auto 0;
    }

    .comparison {
      flex: 1;
      min-width: 300px;
      max-width: 500px;
      background: rgb(255, 254, 254);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition:  all 0.3s ease;
    }

    .comparison:hover {
      transform: translateY(-5px);
    }

    .comparison-title {
      font-size: 1.3rem;
      margin-bottom: 20px;
      color:  #1b5e20;
    }

    .comparison-images {
      display: flex;
      flex: 1;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      position: relative;
    }

    .comparison-image img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: all 0.3s ease;
    }

    .comparison-image:hover img {
      transform: scale(1.03);
    }

    .image-label {
      position: absolute;
      bottom: 10px;
      left: 0;
      right: 0;
      background-color: rgba(0,0,0,0.6);
      color: white;
      padding: 5px;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .comparison-stats {
      display: flex;
      justify-content: space-around;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #eee;
    }

    .stat-item {
      text-align: center;
    }

    .stat-number {
      font-size: 1.5rem;
      font-weight: 700;
      color:#2e7d32;
    }

    .stat-label {
      font-size: 0.8rem;
      color: #666;
    }

    /* Testimonials Section */
    .testimonials {
      padding: 80px 5%;
      background-color: white;
      text-align: center;
    }

    .testimonial-cards {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
      max-width: 1200px;
      margin: 40px auto 0;
    }

    .testimonial-card {
      flex: 1;
      min-width: 300px;
      max-width: 350px;
      background: #f9f9f9;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      position: relative;
      text-align: left;
    }

    .testimonial-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .testimonial-card:before {
      content: '\201C';
      font-family: Georgia, serif;
      font-size: 4rem;
      color: #a5d6a7;
      position: absolute;
      top: 10px;
      left: 15px;
      line-height: 1;
      opacity: 0.3;
    }

    .testimonial-text {
      font-size: 1rem;
      color: #555;
      margin-bottom: 20px;
      position: relative;
      z-index: 1;
      font-style: italic;
    }

    .testimonial-author {
      display: flex;
      align-items: center;
    }

    .author-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      overflow: hidden;
      margin-right: 15px;
      border: 3px solid #a5d6a7;
    }

    .author-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .author-info h4 {
      font-size: 1.1rem;
      margin-bottom: 5px;
      color: #1b5e20;
    }

    .author-info p {
      font-size: 0.8rem;
      color: #777;
    }

    /* CTA Section */
    .portfolio-cta {
      padding: 80px 5%;
      background: linear-gradient(rgba(3, 3, 3, 0.9), rgba(27, 29, 27, 0.9)), 
                  url('cta3.jpg') no-repeat center center/cover;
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
      color: white;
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
      .portfolio-header h1 {
        font-size: 2.8rem;
      }
      
      .project-grid {
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      }
    }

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
      
      .portfolio-header h1 {
        font-size: 2.2rem;
      }
      
      .portfolio-header p {
        font-size: 1rem;
      }
      
      .btn {
        padding: 10px 20px;
      }
      
      .comparison-images {
        flex-direction: column;
      }
    }

    @media (max-width: 576px) {
      .portfolio-header h1 {
        font-size: 1.8rem;
      }
      
      .btn-outline {
        margin-left: 0;
        margin-top: 15px;
      }
      
      .section-title {
        font-size: 2rem;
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
  <!-- Portfolio Header -->
  <section class="portfolio-header">
    <h1>Our Garden Design Portfolio</h1>
    <p>Explore our collection of completed projects where we've transformed outdoor spaces through collaborative design between clients and engineers.</p>

  </section>

  <!-- Portfolio Projects -->
  <section class="portfolio-projects">
    <h2 class="section-title">Featured Projects</h2>

    <!-- Modern Gardens -->
    <div class="project-category">
      <h3 class="category-title">Modern Garden Designs</h3>
      <div class="project-grid">
        <div class="project-card" data-category="modern residential">
          <div class="project-image">
            <img src="luxury1.jpeg">
            <span class="project-tag">Modern</span>
          </div>
          <div class="project-details">
            <h3>Luxury Urban Garden</h3>
            <ul class="project-features">
              <li>Contemporary geometric layout</li>
              <li>Integrated smart lighting system</li>
              <li>Minimalist water feature</li>
              <li>Drought-resistant planting</li>
            </ul>
            <p class="project-description">A sleek urban garden designed for a Kandy penthouse, blending modern aesthetics with practical outdoor living space.</p>
            <a href="projectdetails1.php" class="project-link">View Project Details</a>
          </div>
        </div>

        <div class="project-card" data-category="modern commercial">
          <div class="project-image">
            <img src="rooftop1.jpg" alt="Rooftop Garden">
            <span class="project-tag">Rooftop</span>
          </div>
          <div class="project-details">
            <h3>Smart Rooftop Escape</h3>
            <ul class="project-features">
              <li>Modular decking system</li>
              <li>Automated irrigation</li>
              <li>Weather-resistant furniture</li>
              <li>Vertical garden walls</li>
            </ul>
            <p class="project-description">Transformed an unused rooftop into a tech-enabled green oasis for a boutique hotel in Colombo.</p>
            <a href="projectdetails2.php" class="project-link">View Project Details</a>
          </div>
        </div>

      </div>
    </div>

    <!-- Eco-Friendly Gardens -->
    <div class="project-category">
      <h3 class="category-title">Eco-Friendly Gardens</h3>
      <div class="project-grid">
        <div class="project-card" data-category="eco residential">
          <div class="project-image">
            <img src="edible1.jpg" alt="Edible Garden">
            <span class="project-tag">Edible</span>
          </div>
          <div class="project-details">
            <h3>Urban Edible Landscape</h3>
            <ul class="project-features">
              <li>Fruit trees and vegetable beds</li>
              <li>Companion planting system</li>
              <li>Organic pest control</li>
              <li>Drip irrigation</li>
            </ul>
            <p class="project-description">A productive garden in Badulla that provides fresh produce while being aesthetically pleasing.</p>
            <a href="projectdetails3.php" class="project-link">View Project Details</a>
          </div>
        </div>

        <div class="project-card" data-category="eco commercial">
          <div class="project-image">
            <img src="native1.jpg" alt="Wildlife Garden">
            <span class="project-tag">Wildlife</span>
          </div>
          <div class="project-details">
            <h3>Native & Eco-Friendly Oasis</h3>
            <ul class="project-features">
              <li> Local & Natura </li>
              <li>Eco-Friendly Practices </li>
              <li> Chemical-Free </li>
              <li> Low Maintenance </li>
            </ul>
            <p class="project-description">Perfect for: Home gardens, schools, offices, or urban spaces! </p>
            <a href="projectdetails4.php" class="project-link">View Project Details</a>
          </div>
        </div>

          </div>
    </div>

    <!-- Small Space Gardens -->
    <div class="project-category">
      <h3 class="category-title">Small Space Solutions</h3>
      <div class="project-grid">
        <div class="project-card" data-category="small residential">
          <div class="project-image">
            <img src="balcony1.jpg" alt="Balcony Garden">
            <span class="project-tag">Balcony</span>
          </div>
          <div class="project-details">
            <h3>Vertical Balcony Oasis</h3>
            <ul class="project-features">
              <li>Space-saving vertical planters</li>
              <li>Foldable furniture system</li>
              <li>Dwarf fruit trees</li>
              <li>Privacy screening</li>
            </ul>
            <p class="project-description">Transformed a 50 sq ft balcony into a multifunctional green retreat with storage and dining space.</p>
            <a href="projectdetails5.php" class="project-link">View Project Details</a>
          </div>
        </div>

            <div class="project-card" data-category="small residential">
          <div class="project-image">
            <img src="tiny1.jpg" alt="Courtyard Garden">
            <span class="project-tag">Courtyard</span>
          </div>
          <div class="project-details">
            <h3>Tiny Courtyard Makeover</h3>
            <ul class="project-features">
              <li>Multilevel planting</li>
              <li>Mirror illusion technique</li>
              <li>Convertible seating</li>
              <li>Focal water feature</li>
            </ul>
            <p class="project-description">A 10'x10' courtyard in Kandy that feels twice its size through clever design techniques.</p>
            <a href="projectdetails6.php" class="project-link">View Project Details</a>
          </div>
        </div>

        <div class="project-card" data-category="small commercial">
          <div class="project-image">
            <img src="store1.jpg" alt="Entrance Garden">
            <span class="project-tag">Entrance</span>
          </div>
          <div class="project-details">
            <h3>Storefront Greenery</h3>
            <ul class="project-features">
              <li>Low-maintenance succulents</li>
              <li>Custom planters</li>
              <li>Brand-aligned colors</li>
              <li>Seasonal rotation system</li>
            </ul>
            <p class="project-description">A welcoming green facade for a boutique in Galle that changes with the seasons.</p>
            <a href="projectdetails7.php" class="project-link">View Project Details</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Before & After Section -->
  <section class="before-after">
    <h2 class="section-title">Transformations</h2>
    <p class="section-subtitle">See the dramatic before and after results of our collaborative design process</p>
    
    <div class="comparison-container">
      <div class="comparison">
        <h3 class="comparison-title">Neglected Backyard to Family Oasis</h3>
        <div class="comparison-images">
          <div class="comparison-image">
            <img src="before3.jpg" alt="Before">
            <div class="image-label">Before</div>
          </div>
          <div class="comparison-image">
            <img src="after3.jpg" alt="After">
            <div class="image-label">After</div>
          </div>
        </div>
        <div class="comparison-stats">
          <div class="stat-item">
            <div class="stat-number">6</div>
            <div class="stat-label">Weeks</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">75%</div>
            <div class="stat-label">More Usable</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Satisfaction</div>
          </div>
        </div>
      </div>

      <div class="comparison">
        <h3 class="comparison-title">Concrete Yard to Urban Jungle</h3>
        <div class="comparison-images">
          <div class="comparison-image">
            <img src="before2.jpg" alt="Before">
            <div class="image-label">Before</div>
          </div>
          <div class="comparison-image">
            <img src="after1.jpg" alt="After">
            <div class="image-label">After</div>
          </div>
        </div>
        <div class="comparison-stats">
          <div class="stat-item">
            <div class="stat-number">4</div>
            <div class="stat-label">Weeks</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">90%</div>
            <div class="stat-label">Greener</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Satisfaction</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials">
    <h2 class="section-title">Client Experiences</h2>
    <p class="section-subtitle">What our clients say about working with our engineers through BloomScape</p>
    
    <div class="testimonial-cards">
      <div class="testimonial-card">
        <p class="testimonial-text">"The collaborative process through BloomScape was fantastic. We got to work directly with the engineer who understood exactly what we wanted. Our small backyard is now our favorite place in the house!"</p>
        <div class="testimonial-author">
          <div class="author-avatar">
            <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Amanda R.">
          </div>
          <div class="author-info">
            <h4>Amanda R.</h4>
            <p>Colombo Residence</p>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <p class="testimonial-text">"As a hotel owner, I needed professional landscaping that would impress guests. BloomScape connected me with the perfect engineer who created a stunning entrance garden that gets compliments daily."</p>
        <div class="testimonial-author">
          <div class="author-avatar">
            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael G.">
          </div>
          <div class="author-info">
            <h4>Michael G.</h4>
            <p>Hotel Owner, Kandy</p>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <p class="testimonial-text">"The eco-garden designed through BloomScape has reduced our water bill by 40% while being beautiful year-round. The engineer was knowledgeable about native plants and sustainable practices."</p>
        <div class="testimonial-author">
          <div class="author-avatar">
            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Priyanka S.">
          </div>
          <div class="author-info">
            <h4>Priyanka S.</h4>
            <p>Eco-Home, Galle</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="portfolio-cta">
    <div class="cta-content">
      <h2>Ready to Create Your Dream Garden?</h2>
      <p>Connect with our expert engineers today and start designing your perfect outdoor space.</p>
      <a href="login.php" class="btn">Get Started</a>
      <a href="services.php" class="btn btn-outline">Our Services</a>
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

  <script>
    // Mobile Navigation Toggle
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
    
    // Portfolio Filtering
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Remove active class from all buttons
        filterBtns.forEach(b => b.classList.remove('active'));
        // Add active class to clicked button
        btn.classList.add('active');
        
        const filter = btn.getAttribute('data-filter');
        
        // Filter project cards
        projectCards.forEach(card => {
          if (filter === 'all' || card.getAttribute('data-category').includes(filter)) {
            card.style.display = 'block';
          } else {
            card.style.display = 'none';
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
         // Get the filter bar element
    const filterBar = document.getElementById('portfolioFilter');
    // Get the header height
    const headerHeight = document.querySelector('.portfolio-header').offsetHeight;
    
    // Function to handle scroll events
    function handleScroll() {
      if (window.scrollY > headerHeight) {
        filterBar.classList.add('scrolled');
      } else {
        filterBar.classList.remove('scrolled');
      }
    }
    
    // Add scroll event listener
    window.addEventListener('scroll', handleScroll);
    
    // Initialize the state on page load
    document.addEventListener('DOMContentLoaded', handleScroll);
      });
    });
  </script>
</body>
</html>
