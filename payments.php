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
  <title>Secure Payment | BloomScape</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8faf7;
      color: #333;
      line-height: 1.6;
    }
    
    h1, h2, h3 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      color: #1b5e20;
    }
    
    /* Navigation */
    .navbar {
      display: flex;
      justify-content: space-between;
      background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
      padding: 20px 5%;
      color: white;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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
      font-size: 16px;
      transition: all 0.3s ease;
      padding: 8px 15px;
      border-radius: 20px;
    }
    
    .nav-links li a:hover {
      background-color: rgba(255,255,255,0.15);
    }
    
    .nav-links li a.btn {
      background-color: #a5d6a7;
      color: #1b5e20;
      font-weight: 600;
    }
    
    .nav-links li a.btn:hover {
      background-color: #c8e6c9;
    }
    
    .logo {
      font-size: 28px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: 'Montserrat', sans-serif;
    }
    
    .logo i {
      color: #a5d6a7;
      transition: transform 0.3s ease;
    }
    
    .logo:hover i {
      transform: rotate(-15deg);
    }
    
    /* Hamburger menu for mobile */
    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }
    
    /* Main Content */
    .main-container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 5%;
      min-height: 70vh;
    }
    
    .page-header {
      text-align: center;
      margin-bottom: 3rem;
      position: relative;
      padding-bottom: 1.5rem;
    }
    
    .page-header h1 {
      font-size: 2.8rem;
      margin-bottom: 1rem;
      position: relative;
      display: inline-block;
    }
    
    .page-header h1:after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, #a5d6a7, #1b5e20);
      border-radius: 2px;
    }
    
    .page-header p {
      color: #555;
      max-width: 600px;
      margin: 0 auto;
      font-size: 1.1rem;
    }
    
    /* Payment Container */
    .payment-wrapper {
      display: flex;
      justify-content: center;
      gap: 3rem;
      flex-wrap: wrap;
    }
    
    .payment-container {
      background-color: white;
      padding: 2.5rem;
      width: 100%;
      max-width: 500px;
      border-radius: 15px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.08);
      animation: fadeIn 1s ease;
      border: 1px solid rgba(0,0,0,0.05);
      position: relative;
      overflow: hidden;
    }
    
    .payment-container:before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 8px;
      background: linear-gradient(90deg, #a5d6a7, #1b5e20);
    }
    
    .payment-container h2 {
      text-align: center;
      margin-bottom: 2rem;
      font-size: 1.8rem;
      position: relative;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
      position: relative;
    }
    
    label {
      font-weight: 500;
      display: block;
      margin-bottom: 0.5rem;
      color: #444;
      font-size: 0.95rem;
    }
    
    input {
      width: 100%;
      padding: 0.8rem 1rem;
      font-size: 1rem;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      transition: all 0.3s;
      background-color: #f8faf7;
    }
    
    input:focus {
      border-color: #1b5e20;
      outline: none;
      box-shadow: 0 0 0 3px rgba(27, 94, 32, 0.1);
      background-color: white;
    }
    
    .form-row {
      display: flex;
      gap: 1rem;
    }
    
    .form-row .form-group {
      flex: 1;
    }
    
    .pay-btn {
      width: 100%;
      background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
      color: white;
      padding: 1rem;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 1rem;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 15px rgba(27, 94, 32, 0.2);
      position: relative;
      overflow: hidden;
    }
    
    .pay-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(27, 94, 32, 0.3);
    }
    
    .pay-btn:active {
      transform: translateY(0);
    }
    
    .pay-btn i {
      margin-right: 8px;
    }
    
    .payment-methods {
      margin-top: 2rem;
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      flex-wrap: wrap;
    }
    
    .payment-methods img {
      height: 24px;
      filter: grayscale(100%);
      opacity: 0.7;
      transition: all 0.3s;
    }
    
    .payment-methods img:hover {
      filter: grayscale(0);
      opacity: 1;
      transform: scale(1.1);
    }
    
    /* Order Summary */
    .order-summary {
      background-color: white;
      padding: 2rem;
      border-radius: 15px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.08);
      height: fit-content;
      max-width: 350px;
      border: 1px solid rgba(0,0,0,0.05);
      position: relative;
    }
    
    .order-summary h3 {
      margin-bottom: 1.5rem;
      font-size: 1.5rem;
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 1rem;
      text-align: center;
    }
    
    .summary-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px dashed #e2e8f0;
    }
    
    .summary-item:last-child {
      border-bottom: none;
    }
    
    .summary-total {
      font-weight: 600;
      font-size: 1.2rem;
      margin-top: 1.5rem;
      padding-top: 1rem;
      border-top: 2px solid #e2e8f0;
      display: flex;
      justify-content: space-between;
      color: #1b5e20;
    }
    
    .secure-badge {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-top: 1.5rem;
      color: #4caf50;
      font-size: 0.9rem;
      font-weight: 500;
    }
    
    /* Order Summary Items */
    .summary-items {
      margin-bottom: 1.5rem;
    }
    
    .summary-service {
      font-weight: 500;
      color: #1b5e20;
    }
    
    .summary-price {
      font-weight: 500;
    }
    
    /* Floating Leaves Decoration */
    .leaf-decoration {
      position: absolute;
      opacity: 0.1;
      z-index: -1;
    }
    
    .leaf-1 {
      top: 10%;
      left: 5%;
      transform: rotate(15deg);
      font-size: 80px;
      color: #1b5e20;
    }
    
    .leaf-2 {
      bottom: 15%;
      right: 5%;
      transform: rotate(-10deg);
      font-size: 60px;
      color: #2e7d32;
    }
    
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
    @keyframes fadeIn {
      0% {opacity: 0; transform: translateY(20px);}
      100% {opacity: 1; transform: translateY(0);}
    }
    
    @keyframes float {
      0% {transform: translateY(0px);}
      50% {transform: translateY(-10px);}
      100% {transform: translateY(0px);}
    }
    
    .floating {
      animation: float 4s ease-in-out infinite;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .nav-links {
        display: none;
        position: absolute;
        top: 80px;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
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
      
      .payment-wrapper {
        flex-direction: column;
        align-items: center;
      }
      
      .order-summary {
        max-width: 100%;
      }
      
      .form-row {
        flex-direction: column;
        gap: 0;
      }
      
      .page-header h1 {
        font-size: 2.2rem;
      }
      
      .footer-container {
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
        <i class="fas fa-leaf floating"></i>
        <span>BloomScape</span>
      </div>
      <ul class="nav-links" id="navLinks">
        <li><a href="home.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="Portfolio.php">Portfolio</a></li>
        <li><a href="meetTeam.php">Meet Our Team</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
      <div class="hamburger" id="hamburger">
        <i class="fas fa-bars"></i>
      </div>
    </nav>
  </header>

  <!-- Main Content -->
  <div class="main-container">
    <div class="page-header">
      <h1>Complete Your Payment</h1>
      <p>Secure payment processing for your garden design project. Your dream landscape is just a payment away!</p>
    </div>
    
    <div class="payment-wrapper">
      <!-- Payment Form -->
      <div class="payment-container">
        <i class="fas fa-leaf leaf-decoration leaf-1"></i>
        <i class="fas fa-leaf leaf-decoration leaf-2"></i>
        <h2>Payment Details</h2>
        <form action="process_payment.php" method="POST" onsubmit="return validatePayment()">
          <div class="form-group">
            <label for="cardName">Cardholder Name</label>
            <input type="text" id="cardName" name="cardName" placeholder="John Doe" required>
          </div>

          <div class="form-group">
            <label for="cardNumber">Card Number</label>
            <input type="text" id="cardNumber" name="cardNumber" maxlength="19" placeholder="1234 5678 9012 3456" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="expiry">Expiry Date</label>
              <input type="month" id="expiry" name="expiry" required>
            </div>

            <div class="form-group">
              <label for="cvv">CVV</label>
              <input type="password" id="cvv" name="cvv" maxlength="4" placeholder="123" required>
              <small style="color: #777; font-size: 0.8rem; margin-top: 0.3rem; display: block;">3 or 4 digits on back of card</small>
            </div>
          </div>

          <div class="form-group">
            <label for="amount">Amount (LKR)</label>
            <input type="number" id="amount" name="amount" min="100" placeholder="1000" required>
          </div>

          <button type="submit" class="pay-btn">
            <i class="fas fa-lock"></i> Pay Securely
          </button>
          
          <div class="secure-badge">
            <i class="fas fa-shield-alt"></i>
            <span>256-bit SSL Secure Payment</span>
          </div>
          
          <div class="payment-methods">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/visa/visa-original.svg" alt="Visa">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mastercard/mastercard-original.svg" alt="Mastercard">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/paypal/paypal-original.svg" alt="PayPal">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/apple/apple-original.svg" alt="Apple Pay">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/google/google-original.svg" alt="Google Pay">
          </div>
        </form>
      </div>

    </div> <!-- end of payment-wrapper -->

  </div>

 <!-- Footer -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-about">
      <div class="footer-logo">
        <i class="fas fa-leaf"></i>
        <span>BloomScape</span>
      </div>
      <p>Transforming outdoor spaces across Sri Lanka with innovative landscape designs and sustainable solutions.</p>
    
    </div>
    
    <div class="footer-links">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="Portfolio.php">Portfolio</a></li>
        <li><a href="meetTeam.php">Meet Our Team</a></li>
        <li><a href="login.php">Login</a></li>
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
        <li><a href="services.php">Sustainable Landscaping</a></li>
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
    <p>&copy; 2025 BloomScape. All rights reserved. | <a href="#" style="color: rgba(255,255,255,0.6);">Privacy Policy</a> | <a href="#" style="color: rgba(255,255,255,0.6);">Terms of Service</a></p>
  </div>
</footer>

  <script>
    // Mobile Navigation Toggle
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      hamburger.innerHTML = navLinks.classList.contains('active') ? 
        '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
    });
    
    // Form Validation
    function validatePayment() {
      const card = document.getElementById('cardNumber').value.replace(/\s/g, '');
      const cvv = document.getElementById('cvv').value;
      const cardName = document.getElementById('cardName').value;
      const amount = document.getElementById('amount').value;
      const expiry = document.getElementById('expiry').value;
      
      // Validate cardholder name
      if (!/^[a-zA-Z\s]+$/.test(cardName)) {
        alert("Please enter a valid cardholder name (letters and spaces only)");
        return false;
      }

      // Validate card number (Luhn algorithm)
      if (!validateCardNumber(card)) {
        alert("Please enter a valid 16-digit card number");
        return false;
      }

      // Validate CVV
      if (isNaN(cvv) || (cvv.length !== 3 && cvv.length !== 4)) {
        alert("Invalid CVV - must be 3 or 4 digits");
        return false;
      }
      
      // Validate expiry date
      if (!expiry) {
        alert("Please select an expiry date");
        return false;
      }
      
      const currentDate = new Date();
      const selectedDate = new Date(expiry + '-01');
      
      if (selectedDate < currentDate) {
        alert("The card expiry date must be in the future");
        return false;
      }

      // Validate amount
      if (parseFloat(amount) < 100) {
        alert("Minimum payment amount is LKR 100.00");
        return false;
      }

      // If all validations pass
      return true;
    }
    
    // Luhn algorithm for card validation
    function validateCardNumber(cardNumber) {
      cardNumber = cardNumber.replace(/\s/g, '');
      // Only check for 16 digits and numeric, skip Luhn for demo
      return cardNumber.length === 16 && !isNaN(cardNumber);
    }
    
    // Format card number with spaces as user types
    document.getElementById('cardNumber').addEventListener('input', function(e) {
      let value = e.target.value.replace(/\s/g, '');
      if (value.length > 0) {
        value = value.match(new RegExp('.{1,4}', 'g')).join(' ');
      }
      e.target.value = value;
    });
    
    // Format card number on page load if already has value
    document.addEventListener('DOMContentLoaded', function() {
      const cardInput = document.getElementById('cardNumber');
      if (cardInput.value) {
        let value = cardInput.value.replace(/\s/g, '');
        if (value.length > 0) {
          value = value.match(new RegExp('.{1,4}', 'g')).join(' ');
          cardInput.value = value;
        }
      }
      
      // Set default amount if empty
      const amountInput = document.getElementById('amount');
      if (!amountInput.value) {
        amountInput.value = '24675';
      }
    });
    
    // Add floating animation to leaves
    const leaves = document.querySelectorAll('.fa-leaf');
    leaves.forEach((leaf, index) => {
      if (index > 0) { // Skip the logo leaf which already has animation
        leaf.classList.add('floating');
        leaf.style.animationDelay = `${index * 0.5}s`;
      }
    });
  </script>
</body>
</html>