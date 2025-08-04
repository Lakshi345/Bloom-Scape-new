<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php include 'db_connection.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    // Sanitize input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $team_member = trim($_POST['team_member'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Prepare and execute insert
    $stmt = $conn->prepare('INSERT INTO contact (name, email, phone, team_member, message) VALUES (?, ?, ?, ?, ?)');
    if ($stmt) {
        $stmt->bind_param('sssss', $name, $email, $phone, $team_member, $message);
        $stmt->execute();
        $success = true;
        $stmt->close();
    } else {
        $error = 'Database error. Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Meet Our Team - BloomScape</title>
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
      color: #a5d6a7;
    }

    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }

    /* Hero Section for Team Page */
    .team-hero {
      width: 100%;
      height: 60vh;
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.4)), 
                  url('meet.webp') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      padding: 0 20px;
    }

    .team-hero-content {
      max-width: 800px;
      animation: fadeIn 1.5s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .team-hero h1 {
      font-size: 3.5rem;
      margin-bottom: 20px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .team-hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }

    /* Team Section */
    .team-section {
      padding: 100px 5%;
      background-color: #f9f9f9;
      text-align: center;
    }

    .section-title {
      color: #1b5e20;
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .section-subtitle {
      color:  #333;
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto 50px;
    }

    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .team-member {
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      transition:all 0.3s ease;
      position: relative;
    }

    .team-member:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }

    .member-image {
      height: 300px;
      overflow: hidden;
    }

    .member-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: all 0.3s ease;
    }

    .team-member:hover .member-image img {
      transform: scale(1.05);
    }

    .member-info {
      padding: 25px 20px;
    }

    .member-info h3 {
      color:  #1b5e20;
      margin-bottom: 5px;
      font-size: 1.4rem;
    }

    .member-info p.position {
      color: #2e7d32;
      font-weight: 500;
      margin-bottom: 15px;
    }

    .member-info p.bio {
      font-size: 0.95rem;
      margin-bottom: 20px;
      color: #666;
    }

    .social-links {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .social-links a {
      color:  #1b5e20;
      background-color: #f0f0f0;
      width: 35px;
      height: 35px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .social-links a:hover {
      background-color: #1b5e20;
      color: white;
    }

    /* Specialties Tags */
    .specialties {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 8px;
      margin-top: 15px;
    }

    .specialty-tag {
      background-color: #a5d6a7;
      color:#1b5e20;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }

    /* Contact Form Section */
    .contact-section {
      padding: 100px 5%;
      background-color: white;
    }

    .contact-container {
      display: flex;
      max-width: 1200px;
      margin: 0 auto;
      background-color: #f9f9f9;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .contact-info {
      flex: 1;
      padding: 50px;
      background-color:  #1b5e20;
      color: white;
    }

    .contact-info h2 {
      color: white;
      margin-bottom: 30px;
      font-size: 2rem;
    }

    .contact-item {
      display: flex;
      align-items: flex-start;
      gap: 15px;
      margin-bottom: 25px;
    }

    .contact-icon {
      font-size: 1.2rem;
      color:#a5d6a7;
      margin-top: 3px;
    }

    .contact-text h4 {
      font-size: 1.1rem;
      margin-bottom: 5px;
    }

    .contact-text p, .contact-text a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .contact-text a:hover {
      color: white;
    }

    .contact-form {
      flex: 1;
      padding: 50px;
    }

    .form-group {
      margin-bottom: 25px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color:#1b5e20;
    }

    .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      outline: none;
      border-color: #2e7d32;
      box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
    }

    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }

    /* Buttons - Consistent with home page */
    .btn {
      display: inline-block;
      padding: 12px 30px;
      background-color: #2e7d32;
      color: white;
      text-decoration: none;
      border-radius: 30px;
      font-weight: 500;
      transition:  all 0.3s ease;
      border: none;
      cursor: pointer;
      font-size: 1rem;
    }

    .btn:hover {
      background-color: #1b5e20;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-block {
      display: block;
      width: 100%;
    }

    /* Footer - Consistent with home page */
    .footer {
      background-color: #1b5e20;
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
      color:  #a5d6a7;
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

    .footer-contact-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 15px;
      color: rgba(255,255,255,0.8);
    }

    .footer-contact-item i {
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
      .team-hero h1 {
        font-size: 2.8rem;
      }
      
      .contact-container {
        flex-direction: column;
      }
      
      .contact-info, .contact-form {
        padding: 40px;
      }
    }

    @media (max-width: 768px) {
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
      
      .team-hero h1 {
        font-size: 2.2rem;
      }
      
      .btn {
        padding: 10px 20px;
      }
    }

    @media (max-width: 576px) {
      .team-hero h1 {
        font-size: 1.8rem;
      }
      
      .team-hero p {
        font-size: 1rem;
      }
      
      .team-grid {
        grid-template-columns: 1fr;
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

  <!-- Hero Section -->
  <section class="team-hero">
    <div class="team-hero-content">
      <h1>Meet Our Expert Team</h1>
      <p>Get to know the passionate landscape engineers and designers who bring your garden dreams to life</p>
    </div>
  </section>

  <!-- Team Section -->
  <section class="team-section">
    <h2 class="section-title">Our Creative Minds</h2>
    <p class="section-subtitle">Each member of our team brings unique expertise to create your perfect outdoor space</p>
    <div class="team-grid">
      <?php
        $result = $conn->query('SELECT name, email FROM engineer ORDER BY id ASC');
        $defaultImages = [
          'people6.jpg',
          'people3.jpg',
          'people4.jpg',
          'people5.jpg',
          'people2.webp'
        ];
        $defaultPositions = [
          'Lead Landscape Architect',
          'Urban Garden Specialist',
          'Plant & Soil Expert',
          'Landscape Designer',
          '3D Design Specialist'
        ];
        $i = 0;
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $img = $defaultImages[$i % count($defaultImages)];
            $pos = $defaultPositions[$i % count($defaultPositions)];
            echo '<div class="team-member">';
            echo '<div class="member-image">';
            echo '<img src="' . $img . '" alt="Engineer">';
            echo '</div>';
            echo '<div class="member-info">';
            echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
            echo '<p class="position">' . $pos . '</p>';
            echo '<p class="bio">Email: ' . htmlspecialchars($row['email']) . '</p>';
            echo '</div>';
            echo '</div>';
            $i++;
          }
        } else {
          echo '<p>No engineers found.</p>';
        }
      ?>
    </div>
  </section>

  <!-- Contact Form Section -->
  <section class="contact-section">
    <h2 class="section-title" style="text-align: center; margin-bottom: 50px;">Connect With Our Team</h2>
    
    <div class="contact-container">
      <div class="contact-info">
        <h2>Get In Touch</h2>
        
        <div class="contact-item">
          <div class="contact-icon">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <div class="contact-text">
            <h4>Our Office</h4>
            <p>123 Garden Lane, Colombo 05, Sri Lanka</p>
          </div>
        </div>
        
        <div class="contact-item">
          <div class="contact-icon">
            <i class="fas fa-phone-alt"></i>
          </div>
          <div class="contact-text">
            <h4>Call Us</h4>
            <p>+94 76 031 9773</p>
            <p>+94 11 234 5678</p>
          </div>
        </div>
        
        <div class="contact-item">
          <div class="contact-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <div class="contact-text">
            <h4>Email Us</h4>
            <a href="mailto:team@bloomscape.lk">team@bloomscape.lk</a>
          </div>
        </div>
        
        <div class="contact-item">
          <div class="contact-icon">
            <i class="fas fa-clock"></i>
          </div>
          <div class="contact-text">
            <h4>Working Hours</h4>
            <p>Monday - Friday: 9am - 6pm</p>
            <p>Saturday: 10am - 4pm</p>
          </div>
        </div>
      </div>
      
      <div class="contact-form">
        <form id="teamContactForm" method="post" action="">
          <?php if (!empty($success)): ?>
            <script>
              window.onload = function() {
                alert('Message sent successfully!');
              };
            </script>
            <div style="color: green; margin-bottom: 15px;">Thank you! Your message has been sent.</div>
          <?php elseif (!empty($error)): ?>
            <div style="color: red; margin-bottom: 15px;">Error: <?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="form-control">
          </div>
          
          <div class="form-group">
            <label for="team-member">Team Member to Contact (Optional)</label>
            <select id="team-member" name="team_member" class="form-control">
              <option value="">Select a team member</option>
              <option value="Nimali Perera">Nimali Perera</option>
              <option value="Sanath Fernando">Sanath Fernando</option>
              <option value="Kamala Wijesinghe">Kamala Wijesinghe</option>
              <option value="Dinesh Rathnayake">Dinesh Rathnayake</option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" name="message" class="form-control" required></textarea>
          </div>
          
          <button type="submit" name="contact_submit" class="btn btn-block">Send Message</button>
        </form>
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
        <div class="footer-contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>123 Garden Lane, Colombo 05, Sri Lanka</span>
        </div>
        <div class="footer-contact-item">
          <i class="fas fa-phone-alt"></i>
          <span>+94 76 031 9773</span>
        </div>
        <div class="footer-contact-item">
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
