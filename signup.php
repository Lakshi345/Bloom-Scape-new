<?php include 'db_connection.php'; ?>
<?php
$signup_success = false;
$signup_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // Engineer email list
    $engineer_emails = [
        'eng1@email.com',
        'eng2@email.com',
        'eng3@email.com',
        'eng4@email.com',
        'eng5@email.com'
    ];
    // Engineer email ekak nam role = engineer, nathnam client
    if (in_array($email, $engineer_emails)) {
        $role = 'engineer';
    } else {
        $role = 'client';
    }

    if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $signup_error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $signup_error = 'Invalid email address.';
    } elseif ($password !== $confirmPassword) {
        $signup_error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $signup_error = 'Password must be at least 6 characters.';
    } else {
        if ($role === 'engineer') {
            // Engineer limit check
            $result = $conn->query('SELECT COUNT(*) as count FROM engineer');
            $row = $result->fetch_assoc();
            if ($row['count'] >= 5) {
                $signup_error = 'Engineer limit reached. Signup not allowed.';
            } else {
                // Engineer insert
                $stmt = $conn->prepare('INSERT INTO engineer (name, email) VALUES (?, ?)');
                $stmt->bind_param('ss', $name, $email);
                $stmt->execute();
                $stmt->close();
                // User table insert with role engineer
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt2 = $conn->prepare('INSERT INTO user (name, email, password, role) VALUES (?, ?, ?, ?)');
                $stmt2->bind_param('ssss', $name, $email, $hashed_password, $role);
                if ($stmt2->execute()) {
                    header('Location: login.php?signup=success');
                    exit();
                } else {
                    $signup_error = 'Could not create account.';
                }
                $stmt2->close();
            }
        } else {
            // User signup (client)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $conn->prepare('INSERT INTO user (name, email, password, role) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssss', $name, $email, $hashed_password, $role);
                if ($stmt->execute()) {
                    header('Location: login.php?signup=success');
                    exit();
                } else {
                    $signup_error = 'Could not create account.';
                }
                $stmt->close();
            } catch (mysqli_sql_exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    $signup_error = 'This email is already registered.';
                } else {
                    $signup_error = 'Could not create account.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up - BloomScape</title>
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
      font-family: 'Poppins', sans-serif;
      color: #333;
      line-height: 1.6;
      height: 100%;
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
      color: #a5d6a7;
    }

    /* Hamburger menu for mobile */
    .hamburger {
      display: none;
      cursor: pointer;
      font-size: 24px;
    }

    /* Signup Container */
    .signup-container {
      display: flex;
      min-height: calc(100vh - 80px);
    }

    .signup-image {
      flex: 1;
      background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                  url('login-bg.jpg') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 0 5%;
      color: white;
    }

    .signup-image h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .signup-image p {
      font-size: 1.1rem;
      max-width: 500px;
    }

    .signup-form-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      background-color: #f9f9f9;
    }

    .signup-form {
      width: 100%;
      max-width: 450px;
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 5px 30px rgba(0,0,0,0.1);
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .signup-form h2 {
      color: #1b5e20;
      font-size: 2rem;
      margin-bottom: 10px;
      text-align: center;
    }

    .signup-form p {
      color: #666;
      margin-bottom: 30px;
      text-align: center;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #444;
    }

    .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #2e7d32;
      box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
      outline: none;
    }

    .password-container {
      position: relative;
    }

    .password-toggle {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #777;
    }

    /* Buttons */
    .btn {
      display: inline-block;
      width: 100%;
      padding: 12px;
      background-color: #2e7d32;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      font-size: 16px;
      text-align: center;
    }

    .btn:hover {
      background-color: #1b5e20;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-google {
      background-color: white;
      color: #444;
      border: 1px solid #ddd;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-top: 15px;
    }

    .btn-google:hover {
      background-color: #f9f9f9;
      border-color: #ccc;
    }

    .divider {
      display: flex;
      align-items: center;
      margin: 20px 0;
      color: #999;
      font-size: 14px;
    }

    .divider::before,
    .divider::after {
      content: "";
      flex: 1;
      border-bottom: 1px solid #ddd;
    }

    .divider::before {
      margin-right: 10px;
    }

    .divider::after {
      margin-left: 10px;
    }

    .login-link {
      text-align: center;
      margin-top: 20px;
      color: #666;
    }

    .login-link a {
      color: #2e7d32;
      text-decoration: none;
      font-weight: 500;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    /* Success message */
    .success-message {
      display: none;
      background-color: #e8f5e9;
      border: 1px solid #a5d6a7;
      color: #2e7d32;
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 20px;
      text-align: center;
    }

    /* Error messages */
    .error-message {
      color: #d32f2f;
      font-size: 14px;
      margin-top: 5px;
      display: none;
    }

    .form-group.error .error-message {
      display: block;
    }

    .form-group.error .form-control {
      border-color: #d32f2f;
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
      color: #a5d6a7;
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
      .signup-container {
        flex-direction: column;
      }
      
      .signup-image {
        padding: 40px 5%;
        text-align: center;
        align-items: center;
      }
      
      .signup-image p {
        max-width: 100%;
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
      
      .signup-form {
        padding: 30px;
      }
    }

    @media (max-width: 576px) {
      .signup-form {
        padding: 25px;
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
      </ul>
      <div class="hamburger" id="hamburger">
        <i class="fas fa-bars"></i>
      </div>
    </nav>
  </header>
    <div class="signup-form-container">
      <form class="signup-form" id="signupForm" method="POST" action="">
        <h2>Create Your Account</h2>
        <p>Fill in your details to get started</p>
        <?php if ($signup_success): ?>
          <div class="success-message" style="display:block;">
            <i class="fas fa-check-circle"></i> Account created successfully! <a href="login.php">Login here</a>.
          </div>
        <?php elseif ($signup_error): ?>
          <div class="error-message" style="display:block; text-align:center; margin-bottom:15px;">
            <?php echo htmlspecialchars($signup_error); ?>
          </div>
        <?php endif; ?>
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required value="<?php echo ($_SERVER['REQUEST_METHOD'] === 'POST' && $signup_error) ? htmlspecialchars($_POST['name']) : ''; ?>">
          <div class="error-message" id="name-error"></div>
        </div>
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required value="<?php echo ($_SERVER['REQUEST_METHOD'] === 'POST' && $signup_error) ? htmlspecialchars($_POST['email']) : ''; ?>">
          <div class="error-message" id="email-error"></div>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-container">
            <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
            <i class="fas fa-eye password-toggle" id="togglePassword"></i>
          </div>
          <div class="error-message" id="password-error"></div>
        </div>
        <div class="form-group">
          <label for="confirmPassword">Confirm Password</label>
          <div class="password-container">
            <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Confirm your password" required>
            <i class="fas fa-eye password-toggle" id="toggleConfirmPassword"></i>
          </div>
          <div class="error-message" id="confirm-error"></div>
        </div>
        <input type="hidden" name="role" value="user"> <!-- default role -->
        <button type="submit" class="btn">Create Account</button>
        
        <div class="divider">or sign up with</div>
        
        <button type="button" class="btn btn-google">
          <i class="fab fa-google"></i> Google
        </button>
        
        <div class="login-link">
          Already have an account? <a href="login.php">Login here</a>
        </div>
      </form>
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
    // Password Toggle
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.classList.toggle('fa-eye-slash');
    });
  </script>
</body>
</html>