<?php 
include 'db_connection.php'; 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form data
    $full_name = mysqli_real_escape_string($conn, $_POST['fullName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $property_size = mysqli_real_escape_string($conn, $_POST['propertySize']);
    $service_type = mysqli_real_escape_string($conn, $_POST['service']);
    $consultant = isset($_POST['consultant']) ? mysqli_real_escape_string($conn, $_POST['consultant']) : NULL;
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointmentDate']);
    $time_slot = mysqli_real_escape_string($conn, $_POST['time']);
    $notes = isset($_POST['notes']) ? mysqli_real_escape_string($conn, $_POST['notes']) : NULL;

    $sql = "INSERT INTO bookings (full_name, email, phone, property_size, service_type, consultant, appointment_date, time_slot, notes) VALUES ('$full_name', '$email', '$phone', '$property_size', '$service_type', '$consultant', '$appointment_date', '$time_slot', '$notes')";
    if (mysqli_query($conn, $sql)) {
        // Add corresponding project as Pending
        $project_title = $service_type . ' for ' . $full_name;
        $description = $notes ? $notes : $service_type . ' booking project';
        $start_date = $appointment_date;
        $end_date = NULL;
        $insert_project = "INSERT INTO projects (project_title, client_name, description, start_date, end_date, status, created_at) VALUES ('" . mysqli_real_escape_string($conn, $project_title) . "', '" . mysqli_real_escape_string($conn, $full_name) . "', '" . mysqli_real_escape_string($conn, $description) . "', '" . mysqli_real_escape_string($conn, $start_date) . "', NULL, 'Pending', NOW())";
        mysqli_query($conn, $insert_project);
        echo '<script>document.addEventListener("DOMContentLoaded", function() { document.getElementById("confirmationModal").classList.add("active"); });</script>';
    } else {
        $error = 'Error: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book a Consultation - BloomScape</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      scroll-behavior: smooth;
      font-family: 'Poppins', sans-serif;
      color: #333;
      line-height: 1.6;
      background-color: #f9f9f9;
    }

    h1, h2, h3 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
    }

    /* Navigation */
    .navbar {
      display: flex;
      justify-content: space-between;
      background-color:#1b5e20;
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

    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }

    /* Booking Hero Section */
    .booking-hero {
      width: 100%;
      height: 50vh;
      background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3)), 
                  url('bookconsultation.avif') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      padding: 0 20px;
    }

    .booking-hero-content {
      max-width: 800px;
      animation: fadeIn 1.5s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .booking-hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .booking-hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }

    /* Booking Section */
    .booking-section {
      padding: 80px 5%;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 50px;
      max-width: 1400px;
      margin: 0 auto;
    }

    .booking-container {
      flex: 1;
      min-width: 300px;
      max-width: 600px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      padding: 40px;
      position: relative;
      overflow: hidden;
    }

    .booking-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 10px;
      background: linear-gradient(90deg, #a5d6a7, #2e7d32);
    }

    .booking-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .booking-header h2 {
      color:#1b5e20;
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .booking-header p {
      color: #666;
    }

    /* Form Styles */
    .booking-form .form-group {
      margin-bottom: 25px;
    }

    .booking-form label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #1b5e20;
    }

    .booking-form .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-family: 'Poppins', sans-serif;
      transition:all 0.3s ease;
    }

    .booking-form .form-control:focus {
      outline: none;
      border-color: #2e7d32;
      box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
    }

    .input-icon {
      position: relative;
    }

    .input-icon i {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      color:  #2e7d32;
    }

    .datepicker {
      z-index: 1001 !important;
    }

    /* Service Selection */
    .service-options {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
      gap: 15px;
      margin-top: 15px;
    }

    .service-option {
      display: none;
    }

    .service-option + label {
      display: block;
      padding: 12px;
      background-color: #f5f5f5;
      border-radius: 6px;
      text-align: center;
      cursor: pointer;
      transition:all 0.3s ease;
      border: 2px solid transparent;
    }

    .service-option:checked + label {
      background-color:  #a5d6a7;
      border-color:  #2e7d32;
      color:  #1b5e20;
      font-weight: 500;
    }

    /* Time Slots */
    .time-slots {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
      gap: 10px;
      margin-top: 15px;
    }

    .time-slot {
      display: none;
    }

    .time-slot + label {
      display: block;
      padding: 10px;
      background-color: #f5f5f5;
      border-radius: 6px;
      text-align: center;
      cursor: pointer;
      transition:all 0.3s ease;
      border: 2px solid transparent;
    }

    .time-slot:checked + label {
      background-color: #2e7d32;
      color: white;
    }

    .time-slot:disabled + label {
      background-color: #eee;
      color: #999;
      cursor: not-allowed;
    }

    /* Booking Summary */
    .booking-summary {
      flex: 1;
      min-width: 300px;
      max-width: 500px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      padding: 40px;
      align-self: flex-start;
      position: sticky;
      top: 100px;
    }

    .summary-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .summary-header h2 {
      color:#2e7d32;
      font-size: 1.8rem;
      margin-bottom: 10px;
    }

    .summary-details {
      border-top: 1px solid #eee;
      border-bottom: 1px solid #eee;
      padding: 20px 0;
      margin-bottom: 20px;
    }

    .summary-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
    }

    .summary-item:last-child {
      margin-bottom: 0;
    }

    .summary-item .label {
      color: #666;
    }

    .summary-item .value {
      font-weight: 500;
    }

    .summary-total {
      display: flex;
      justify-content: space-between;
      font-size: 1.2rem;
      font-weight: 600;
      color:#2e7d32;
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
      background-color:#2e7d32;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-block {
      display: block;
      width: 100%;
      text-align: center;
    }

    /* Confirmation Modal */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0,0,0,0.7);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 2000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .modal-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    .confirmation-modal {
      background-color: white;
      border-radius: 15px;
      max-width: 500px;
      width: 90%;
      padding: 40px;
      text-align: center;
      position: relative;
      transform: translateY(20px);
      transition: all 0.3s ease;
    }

    .modal-overlay.active .confirmation-modal {
      transform: translateY(0);
    }

    .confirmation-modal i {
      font-size: 4rem;
      color: #2e7d32;
      margin-bottom: 20px;
    }

    .confirmation-modal h2 {
      color: #1b5e20;
      margin-bottom: 15px;
    }

    .confirmation-modal p {
      margin-bottom: 25px;
      color: #666;
    }

    .modal-close {
      position: absolute;
      top: 15px;
      right: 15px;
      font-size: 1.5rem;
      cursor: pointer;
      color: #999;
      transition:all 0.3s ease;
    }

    .modal-close:hover {
      color: #1b5e20;
    }

    /* Footer */
    .footer {
      background-color: #1b5e20;
      color: white;
      padding: 30px 5% 20px;
    }

    .footer-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
      .booking-hero h1 {
        font-size: 2.5rem;
      }
      
      .booking-summary {
        position: static;
        max-width: 600px;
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
      
      .booking-hero h1 {
        font-size: 2rem;
      }
      
      .btn {
        padding: 10px 20px;
      }

      .footer-container {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 576px) {
      .booking-hero {
        height: 40vh;
      }
      
      .booking-hero h1 {
        font-size: 1.8rem;
      }
      
      .booking-hero p {
        font-size: 1rem;
      }
      
      .booking-container,
      .booking-summary {
        padding: 30px 20px;
      }
      
      .service-options {
        grid-template-columns: 1fr 1fr;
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
        <?php if(isset($_SESSION['user_id'])): ?>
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

  <!-- Booking Hero Section -->
  <section class="booking-hero">
    <div class="booking-hero-content">
      <h1>Book Your Garden Consultation</h1>
      <p>Schedule a meeting with our landscape experts to bring your dream garden to life</p>
    </div>
  </section>

  <!-- Booking Section -->
  <section class="booking-section">
    <div class="booking-container">
      <div class="booking-header">
        <h2>Appointment Details</h2>
        <p>Fill in your information and preferred consultation details</p>
      </div>
      
      <!-- Success or Error Message -->
      <?php if (isset($success)) { ?>
        <div style="background:#d4edda;color:#155724;padding:10px;margin-bottom:15px;border-radius:5px;">
          <?php echo $success; ?>
        </div>
      <?php } ?>
      <?php if (isset($error)) { ?>
        <div style="background:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px;border-radius:5px;">
          <?php echo $error; ?>
        </div>
      <?php } ?>
      
      <form id="bookingForm" class="booking-form" method="POST">
        <div class="form-group">
          <label for="fullName">Full Name</label>
          <input type="text" id="fullName" name="fullName" class="form-control" required>
        </div>
        
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>
        
        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" class="form-control" required>
        </div>
        
        <div class="form-group">
          <label for="propertySize">Property Size (sq ft)</label>
          <select id="propertySize" name="propertySize" class="form-control" required>
            <option value="">Select property size</option>
            <option value="small">Under 1,000 sq ft</option>
            <option value="medium">1,000 - 5,000 sq ft</option>
            <option value="large">5,000 - 10,000 sq ft</option>
            <option value="xlarge">Over 10,000 sq ft</option>
          </select>
        </div>
        
        <div class="form-group">
          <label>Service Type</label>
          <div class="service-options">
            <input type="radio" id="initial" name="service" value="Initial Consultation" class="service-option" checked>
            <label for="initial">Initial Consultation</label>
            
            <input type="radio" id="design" name="service" value="Design Plan" class="service-option">
            <label for="design">Design Plan</label>
            
            <input type="radio" id="planting" name="service" value="Planting Design" class="service-option">
            <label for="planting">Planting Design</label>
            
            <input type="radio" id="full" name="service" value="Full Service" class="service-option">
            <label for="full">Full Service</label>
          </div>
        </div>
        
        <div class="form-group">
          <label for="consultant">Preferred Consultant (Optional)</label>
          <select id="consultant" name="consultant" class="form-control">
            <option value="">No preference</option>
            <option value="Nimali Perera">Nimali Perera</option>
            <option value="Sanath Fernando">Sanath Fernando</option>
            <option value="Kamala Wijesinghe">Kamala Wijesinghe</option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="appointmentDate">Appointment Date</label>
          <div class="input-icon">
            <input type="text" id="appointmentDate" name="appointmentDate" class="form-control datepicker" required>
            <i class="far fa-calendar-alt"></i>
          </div>
        </div>
        
        <div class="form-group">
          <label>Available Time Slots</label>
          <div class="time-slots">
            <input type="radio" id="slot1" name="time" value="09:00 AM" class="time-slot" required>
            <label for="slot1">09:00 AM</label>
            
            <input type="radio" id="slot2" name="time" value="11:00 AM" class="time-slot">
            <label for="slot2">11:00 AM</label>
            
            <input type="radio" id="slot3" name="time" value="02:00 PM" class="time-slot">
            <label for="slot3">02:00 PM</label>
            
            <input type="radio" id="slot4" name="time" value="04:00 PM" class="time-slot">
            <label for="slot4">04:00 PM</label>
          </div>
        </div>
        
        <div class="form-group">
          <label for="notes">Special Notes (Optional)</label>
          <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Any specific requirements or information about your project..."></textarea>
        </div>
        
        <button type="submit" class="btn btn-block">Book Consultation</button>
      </form>
    </div>
    
    <!-- Booking Summary -->
    <div class="booking-summary">
      <div class="summary-header">
        <h2>Your Booking Summary</h2>
        <p>Review your consultation details</p>
      </div>
      
      <div class="summary-details">
        <div class="summary-item">
          <span class="label">Service:</span>
          <span class="value" id="summary-service">Initial Consultation</span>
        </div>
        <div class="summary-item">
          <span class="label">Date:</span>
          <span class="value" id="summary-date">Not selected</span>
        </div>
        <div class="summary-item">
          <span class="label">Time:</span>
          <span class="value" id="summary-time">Not selected</span>
        </div>
        <div class="summary-item">
          <span class="label">Consultant:</span>
          <span class="value" id="summary-consultant">No preference</span>
        </div>
        <div class="summary-item">
          <span class="label">Property Size:</span>
          <span class="value" id="summary-size">Not selected</span>
        </div>
      </div>
      
      <div class="summary-total">
        <span>Estimated Cost:</span>
        <span id="summary-cost">LKR 5,000</span>
      </div>
      
      <div class="summary-note">
        <p><small>* Final cost may vary based on project requirements. Payment will be collected after the initial consultation.</small></p>
      </div>
    </div>
  </section>

  <!-- Confirmation Modal -->
  <div class="modal-overlay" id="confirmationModal">
    <div class="confirmation-modal">
      <span class="modal-close" id="modalClose">&times;</span>
      <i class="fas fa-check-circle"></i>
      <h2>Booking Confirmed!</h2>
      <p id="confirmationMessage">Your consultation has been successfully scheduled. We've sent the details to your email address.</p>
      <a href="process_payment.php" class="btn" id="paymentLink">Proceed to Payment</a>
    </div>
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
          <li><a href="services.php">Planting Selection</a></li>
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
          <span>+94 77 123 4567</span>
        </div>
        <div class="footer-contact-item">
          <i class="fas fa-envelope"></i>
          <span>info@bloomscape.lk</span>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2025 BloomScape. All rights reserved.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
  
  <script>
    // Mobile Navigation Toggle
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });
    
    // Initialize Datepicker
    $(document).ready(function(){
      $('#appointmentDate').datepicker({
        format: 'dd MM yyyy',
        startDate: '+1d',
        endDate: '+1m',
        autoclose: true,
        todayHighlight: true,
        daysOfWeekDisabled: [0] 
      });
    });
    
    // Update Summary in Real-Time
    const bookingForm = document.getElementById('bookingForm');
    const serviceOptions = document.querySelectorAll('.service-option');
    const timeSlots = document.querySelectorAll('.time-slot');
    
    // Service Type Update
    serviceOptions.forEach(option => {
      option.addEventListener('change', function() {
        document.getElementById('summary-service').textContent = this.value;
        
        // Update estimated cost based on service
        const costs = {
          'Initial Consultation': 'LKR 5,000',
          'Design Plan': 'LKR 15,000',
          'Planting Design': 'LKR 10,000',
          'Full Service': 'LKR 25,000'
        };
        document.getElementById('summary-cost').textContent = costs[this.value];
      });
    });
    
    // Date Update
    document.getElementById('appointmentDate').addEventListener('change', function() {
      document.getElementById('summary-date').textContent = this.value || 'Not selected';
    });
    
    // Time Slot Update
    timeSlots.forEach(slot => {
      slot.addEventListener('change', function() {
        document.getElementById('summary-time').textContent = this.value || 'Not selected';
      });
    });
    
    // Consultant Update
    document.getElementById('consultant').addEventListener('change', function() {
      document.getElementById('summary-consultant').textContent = this.value || 'No preference';
    });
    
    // Property Size Update
    document.getElementById('propertySize').addEventListener('change', function() {
      const sizes = {
        'small': 'Under 1,000 sq ft',
        'medium': '1,000 - 5,000 sq ft',
        'large': '5,000 - 10,000 sq ft',
        'xlarge': 'Over 10,000 sq ft'
      };
      document.getElementById('summary-size').textContent = 
        this.value ? sizes[this.value] : 'Not selected';
    });
    
    // Close Modal
    document.getElementById('modalClose').addEventListener('click', function() {
      document.getElementById('confirmationModal').classList.remove('active');
    });
    
    // Close modal when clicking outside
    document.getElementById('confirmationModal').addEventListener('click', function(e) {
      if (e.target === this) {
        this.classList.remove('active');
      }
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