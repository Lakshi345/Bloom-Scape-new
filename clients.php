<?php
// Restrict dashboard to client users only
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$user_check = $conn->query("SELECT role FROM user WHERE id = '$user_id' LIMIT 1");
if ($user_check && $user_check->num_rows > 0) {
    $user_row = $user_check->fetch_assoc();
    if ($user_row['role'] !== 'client') {
        echo '<script>alert("Access denied: Clients only."); window.location.href = "login.php";</script>';
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}

// Get client details
$client_sql = "SELECT * FROM user WHERE id = '$user_id' LIMIT 1";
$client_result = $conn->query($client_sql);
$client = $client_result->fetch_assoc();
$client_email = $client['email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Client Bookings - BloomScape</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f5f5;
      color: #607d8b;
      line-height: 1.6;
    }

    .dashboard-header {
      background: linear-gradient(135deg, #1b5e20, #2e7d32);
      color: #ffffff;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .header-title {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .header-title h1 {
      font-size: 1.5rem;
      font-weight: 600;
    }

    .logo {
      width: 40px;
      height: 40px;
      background-color: #ffffff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #2e7d32;
      font-size: 1.2rem;
      font-weight: bold;
    }

    .user-controls {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .notification-bell {
      position: relative;
      color: #ffffff;
      font-size: 1.2rem;
      cursor: pointer;
    }

    .notification-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background-color: #ff9800;
      color: #ffffff;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      font-size: 0.7rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logout-btn {
      background-color: #e53935;
      border: none;
      color: #ffffff;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.3s ease;
    }

    .logout-btn:hover {
      background-color: #c62828;
      transform: translateY(-2px);
    }

    .dashboard-container {
      display: flex;
      min-height: calc(100vh - 68px);
    }

    .sidebar {
      width: 250px;
      background-color: #ffffff;
      padding: 1.5rem 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      z-index: 10;
    }

    .sidebar-header {
      padding: 0 0.5rem 1.5rem;
      border-bottom: 1px solid rgba(0, 0, 0, 0.1);
      margin-bottom: 1rem;
    }

    .sidebar-header h3 {
      font-size: 1rem;
      color: #607d8b;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .sidebar-menu {
      list-style: none;
    }

    .menu-item {
      margin-bottom: 0.5rem;
      border-radius: 8px;
      overflow: hidden;
    }

    .menu-link {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding: 0.8rem 1rem;
      color: #263238;
      text-decoration: none;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .menu-link i {
      width: 24px;
      text-align: center;
      color: #2e7d32;
    }

    .menu-item:hover .menu-link,
    .menu-item.active .menu-link {
      background-color: #a5d6a7;
      color: #1b5e20;
    }

    .menu-item.active .menu-link {
      font-weight: 600;
    }

    .main-content {
      flex: 1;
      padding: 2rem;
      background-color: #f5f5f5;
    }

    .dashboard-section {
      display: none;
      animation: fadeIn 0.5s ease-in-out;
    }

    .dashboard-section.active {
      display: block;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .section-header h2 {
      font-size: 1.5rem;
      color: #1b5e20;
    }

    .search-bar {
      display: flex;
      align-items: center;
      background-color: #ffffff;
      border-radius: 8px;
      padding: 0.5rem 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      width: 300px;
    }

    .search-bar input {
      border: none;
      outline: none;
      flex: 1;
      padding: 0.5rem;
      font-family: 'Poppins', sans-serif;
    }

    .search-bar i {
      color: #607d8b;
    }

    .card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      margin-bottom: 1.5rem;
    }

    .table-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }

    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    }

    th {
      background-color: #a5d6a7;
      color: #1b5e20;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 0.5px;
    }

    tr:hover {
      background-color: rgba(0, 0, 0, 0.02);
    }

    .status-badge {
      display: inline-block;
      padding: 0.3rem 0.8rem;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }

    .status-pending {
      background-color: #fff3e0;
      color: #ff6d00;
    }

    .status-confirmed {
      background-color: #e8f5e9;
      color: #43a047;
    }

    .status-cancelled {
      background-color: #ffebee;
      color: #e53935;
    }

    .status-paid {
      background-color: #e3f2fd;
      color: #1976d2;
    }

    .status-unpaid {
      background-color: #fff3e0;
      color: #fb8c00;
    }

    .action-btn {
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9rem;
    }

    .action-btn i {
      font-size: 0.8rem;
    }

    .view-btn {
      background-color: #2e7d32;
      color: #ffffff;
    }

    .view-btn:hover {
      background-color: #1b5e20;
      transform: translateY(-2px);
    }

    .cancel-btn {
      background-color: #e53935;
      color: #ffffff;
    }

    .cancel-btn:hover {
      background-color: #c62828;
      transform: translateY(-2px);
    }

    .pay-btn {
      background-color: #4caf50;
      color: #ffffff;
    }

    .pay-btn:hover {
      background-color: #388e3c;
      transform: translateY(-2px);
    }

    .reschedule-btn {
      background-color: #2196f3;
      color: #ffffff;
    }

    .reschedule-btn:hover {
      background-color: #1976d2;
      transform: translateY(-2px);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-top: 1.5rem;
    }

    .stat-card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }

    .stat-icon.bookings {
      background-color: #e8f5e9;
      color: #43a047;
    }

    .stat-icon.pending {
      background-color: #fff3e0;
      color: #fb8c00;
    }

    .stat-icon.payments {
      background-color: #e3f2fd;
      color: #1976d2;
    }

    .stat-icon.completed {
      background-color: #f3e5f5;
      color: #8e24aa;
    }

    .stat-value {
      font-size: 2rem;
      font-weight: 700;
      color: #1b5e20;
      margin-bottom: 0.5rem;
    }

    .stat-label {
      color: #607d8b;
      font-size: 0.9rem;
    }

    .booking-details-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(0,0,0,0.5);
      z-index: 1000;
      align-items: center;
      justify-content: center;
    }

    .booking-details-content {
      background: white;
      border-radius: 12px;
      padding: 2rem;
      width: 90%;
      max-width: 600px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 8px 32px rgba(0,0,0,0.15);
      position: relative;
    }

    .close-modal {
      position: absolute;
      top: 1rem;
      right: 1rem;
      font-size: 1.5rem;
      cursor: pointer;
      color: #888;
    }

    .booking-details-content h3 {
      color: #1b5e20;
      margin-bottom: 1.5rem;
    }

    .detail-row {
      display: flex;
      margin-bottom: 1rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #eee;
    }

    .detail-label {
      font-weight: 600;
      color: #607d8b;
      min-width: 150px;
    }

    .detail-value {
      flex: 1;
    }

    .payment-actions {
      display: flex;
      gap: 1rem;
      margin-top: 2rem;
      justify-content: flex-end;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 992px) {
      .sidebar {
        width: 70px;
        padding: 1rem 0.5rem;
      }
      
      .menu-link span {
        display: none;
      }
      
      .sidebar-header {
        display: none;
      }
      
      .menu-link {
        justify-content: center;
        padding: 0.8rem 0;
      }
    }

    @media (max-width: 768px) {
      .dashboard-header {
        flex-direction: column;
        gap: 1rem;
        padding: 1rem;
      }
    }
  </style>
</head>
<body>
  <header class="dashboard-header">
    <div class="header-title">
      <div class="logo"> 
        <i class="fas fa-leaf"></i></div>
      <h1>BloomScape - My Bookings</h1>
    </div>
    <div class="user-controls">
      <button class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
      </button>
    </div>
  </header>

  <div class="dashboard-container">
    <aside class="sidebar">
      <div class="sidebar-header">
        <h3>Client Menu</h3>
      </div>
      <ul class="sidebar-menu">
        <li class="menu-item" onclick="showSection('dashboard')">
          <a href="#" class="menu-link">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li class="menu-item active" onclick="showSection('bookings')">
          <a href="#" class="menu-link">
            <i class="fas fa-calendar-alt"></i>
            <span>My Bookings</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('payments')">
          <a href="#" class="menu-link">
            <i class="fas fa-credit-card"></i>
            <span>Payments</span>
          </a>
        </li>
      </ul>
    </aside>

    <main class="main-content">
      <!-- Bookings Section -->
      <section id="bookings" class="dashboard-section active">
        <div class="section-header">
          <h2>My Bookings</h2>
        </div>
        
        <div class="stats-grid">
          <?php
          // Get booking stats using email
          $total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE email = '$client_email'")->fetch_assoc()['count'];
          ?>
          <div class="stat-card">
            <div class="stat-icon bookings">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-value"><?php echo $total_bookings; ?></div>
            <div class="stat-label">Total Bookings</div>
          </div>
        </div>
        
        <div class="card">
          <div class="table-responsive">
            <table id="bookingsTable">
              <thead>
                <tr>
                  <th>Booking ID</th>
                  <th>Service</th>
                  <th>Consultant</th>
                  <th>Date & Time</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT * FROM bookings WHERE email = '$client_email' ORDER BY appointment_date DESC, time_slot DESC";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    $consultant = $row['consultant'] ?? '';
                    $status = empty($consultant) ? 'Pending' : 'In Progress';
                    $status_class = empty($consultant) ? 'status-pending' : 'status-confirmed';
                    echo '<tr data-id="' . $row['id'] . '">';
                    echo '<td>#' . str_pad($row['id'], 4, '0', STR_PAD_LEFT) . '</td>';
                    echo '<td>' . htmlspecialchars($row['service_type']) . '</td>';
                    echo '<td>' . htmlspecialchars($consultant ?: 'Not assigned') . '</td>';
                    echo '<td>' . htmlspecialchars($row['appointment_date']) . ' ' . htmlspecialchars($row['time_slot']) . '</td>';
                    // Status
                    echo '<td><span class="status-badge ' . $status_class . '">' . $status . '</span></td>';
                    // Actions
                    echo '<td>';
                    echo '<button class="action-btn view-btn" onclick="viewBookingDetails(' . $row['id'] . ')"><i class="fas fa-eye"></i> View</button>';
                    echo '<button class="action-btn pay-btn" onclick="makePayment(' . $row['id'] . ')" style="margin-left:8px;"><i class="fas fa-credit-card"></i> Pay</button>';
                    echo '</td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="6">No bookings found. <a href="#" onclick="showNewBookingModal()" style="color:#2e7d32;text-decoration:underline;"></a>.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
        
        <div class="card" style="margin-bottom:2rem;">
          <h3 style="color:#1b5e20;margin-bottom:1rem;">All Clients</h3>
          <div class="table-responsive">
            <table style="width:100%;">
              <thead>
                <tr>
                  <th>Client ID</th>
                  <th>Name</th>
                  <th>Email</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $clients_result = $conn->query("SELECT id, name, email FROM user WHERE role = 'client'");
                if ($clients_result && $clients_result->num_rows > 0) {
                  while($client_row = $clients_result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>#' . str_pad($client_row['id'], 4, '0', STR_PAD_LEFT) . '</td>';
                    echo '<td>' . htmlspecialchars($client_row['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($client_row['email']) . '</td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="3">No clients found.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
        
       
      </section>

      <!-- Payment Modal -->
      <div class="booking-details-modal" id="paymentModal">
        <div class="booking-details-content">
          <span class="close-modal" onclick="closePaymentModal()">&times;</span>
          <h3>Make Payment</h3>
          <form id="paymentForm">
            <input type="hidden" name="booking_id" id="paymentBookingId">
            
            <div class="detail-row">
              <div class="detail-label">Booking Details</div>
              <div class="detail-value" id="paymentBookingDetails">

              </div>
            </div>
            
            <div class="detail-row">
              <div class="detail-label">Amount</div>
              <div class="detail-value">
                <input type="number" name="amount" id="paymentAmount" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd;">
              </div>
            </div>
            
            <div class="detail-row">
              <div class="detail-label">Payment Method</div>
              <div class="detail-value">
                <select name="payment_method" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd;">
                  <option value="">Select Method</option>
                  <option value="Credit Card">Credit Card</option>
                  <option value="Debit Card">Debit Card</option>
                  <option value="Bank Transfer">Bank Transfer</option>
                  <option value="PayPal">PayPal</option>
                </select>
              </div>
            </div>
            
            <div class="detail-row" id="cardDetails" style="display:none;">
              <div class="detail-label">Card Details</div>
              <div class="detail-value">
                <div style="display:flex;flex-direction:column;gap:8px;">
                  <input type="text" name="card_number" placeholder="Card Number" style="padding:8px;border-radius:6px;border:1px solid #ddd;">
                  <div style="display:flex;gap:8px;">
                    <input type="text" name="card_expiry" placeholder="MM/YY" style="padding:8px;border-radius:6px;border:1px solid #ddd;width:100px;">
                    <input type="text" name="card_cvv" placeholder="CVV" style="padding:8px;border-radius:6px;border:1px solid #ddd;width:80px;">
                  </div>
                </div>
              </div>
            </div>
            
            <div class="payment-actions">
              <button type="button" class="action-btn cancel-btn" onclick="closePaymentModal()">
                <i class="fas fa-times"></i> Cancel
              </button>
              <button type="submit" class="action-btn pay-btn">
                <i class="fas fa-credit-card"></i> Confirm Payment
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- New Booking Modal -->
      <div class="booking-details-modal" id="newBookingModal">
        <div class="booking-details-content">
          <span class="close-modal" onclick="closeNewBookingModal()">&times;</span>
          <h3>New Booking</h3>
          <form id="newBookingForm">
            <div class="detail-row">
              <div class="detail-label">Service Type</div>
              <div class="detail-value">
                <select name="service_type" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd;">
                  <option value="">Select Service</option>
                  <option value="Consultation">Consultation</option>
                  <option value="Design">Design</option>
                  <option value="Maintenance">Maintenance</option>
                  <option value="Other">Other</option>
                </select>
              </div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Date</div>
              <div class="detail-value">
                <input type="date" name="appointment_date" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd;">
              </div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Time Slot</div>
              <div class="detail-value">
                <input type="time" name="time_slot" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd;">
              </div>
            </div>
            <div class="payment-actions">
              <button type="button" class="action-btn cancel-btn" onclick="closeNewBookingModal()">
                <i class="fas fa-times"></i> Cancel
              </button>
              <button type="submit" class="action-btn pay-btn">
                <i class="fas fa-check"></i> Book
              </button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <script>
    // Show section function
    function showSection(sectionId) {
      // Hide all sections
      const sections = document.querySelectorAll('.dashboard-section');
      sections.forEach(section => {
        section.classList.remove('active');
      });
      
      // Show selected section
      document.getElementById(sectionId).classList.add('active');
      
      // Update active menu item
      const menuItems = document.querySelectorAll('.menu-item');
      menuItems.forEach(item => {
        item.classList.remove('active');
      });
      
      // Find and activate the corresponding menu item
      const activeMenuItem = Array.from(menuItems).find(item => {
        const link = item.querySelector('.menu-link');
        return link.textContent.toLowerCase().includes(sectionId);
      });
      
      if (activeMenuItem) {
        activeMenuItem.classList.add('active');
      }
    }
    
    // Logout button functionality
    document.querySelector('.logout-btn').addEventListener('click', () => {
      if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
      }
    });
    
    // Booking search functionality
    document.getElementById('bookingSearch').addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      const rows = document.querySelectorAll('#bookingsTable tbody tr');
      
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
    
    // View booking details
    function viewBookingDetails(bookingId) {
      fetch('get_booking_details.php?id=' + bookingId)
        .then(response => response.text())
        .then(html => {
          document.getElementById('bookingDetailsContent').innerHTML = html;
          document.getElementById('bookingDetailsModal').style.display = 'flex';
          document.getElementById('bookingModalTitle').textContent = 'Booking #' + bookingId.toString().padStart(4, '0');
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error loading booking details');
        });
    }
    
    function closeBookingDetailsModal() {
      document.getElementById('bookingDetailsModal').style.display = 'none';
    }
    
    // New booking modal
    function showNewBookingModal() {
      document.getElementById('newBookingModal').style.display = 'flex';
    }
    
    function closeNewBookingModal() {
      document.getElementById('newBookingModal').style.display = 'none';
    }
    
    // Handle new booking form submission
    document.getElementById('newBookingForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      
      fetch('create_booking.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Booking request submitted successfully!');
          closeNewBookingModal();
          location.reload();
        } else {
          alert('Error: ' + (data.message || 'Could not create booking'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error submitting booking request');
      });
    });
    
    // Cancel booking
    function cancelBooking(bookingId) {
      if (confirm('Are you sure you want to cancel this booking?')) {
        fetch('cancel_booking.php?id=' + bookingId)
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              alert('Booking cancelled successfully');
              location.reload();
            } else {
              alert('Error: ' + (data.message || 'Could not cancel booking'));
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Error cancelling booking');
          });
      }
    }
    
    // Make payment
    function makePayment(bookingId) {
      // Get booking details for payment
      fetch('get_booking_payment_details.php?id=' + bookingId)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            document.getElementById('paymentBookingId').value = bookingId;
            document.getElementById('paymentAmount').value = data.amount;
            
            // Fill booking details
            let detailsHtml = `
              <strong>Service:</strong> ${data.service_type}<br>
              <strong>Date:</strong> ${data.appointment_date} ${data.time_slot}<br>
              <strong>Engineer:</strong> ${data.engineer_name || 'Not assigned yet'}
            `;
            document.getElementById('paymentBookingDetails').innerHTML = detailsHtml;
            
            document.getElementById('paymentModal').style.display = 'flex';
          } else {
            alert('Error: ' + (data.message || 'Could not load payment details'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error loading payment details');
        });
    }
    
    function closePaymentModal() {
      document.getElementById('paymentModal').style.display = 'none';
    }
    
    // Show card details when credit/debit card is selected
    document.querySelector('#paymentForm select[name="payment_method"]').addEventListener('change', function() {
      const cardDetails = document.getElementById('cardDetails');
      if (this.value === 'Credit Card' || this.value === 'Debit Card') {
        cardDetails.style.display = 'flex';
      } else {
        cardDetails.style.display = 'none';
      }
    });
    
 
    // Handle payment form submission
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      
      fetch('process_payment.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then data => {
        if (data.success) {
          alert('Payment processed successfully!');
          closePaymentModal();
          location.reload();
        } else {
          alert('Error: ' + (data.message || 'Payment processing failed'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error processing payment');
      });
    });
    
    // Reschedule booking
    function rescheduleBooking(bookingId) {
     
      alert('Reschedule functionality for booking #' + bookingId.toString().padStart(4, '0') + ' would open here.');
    }
    
    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
      if (event.target.classList.contains('booking-details-modal')) {
        event.target.style.display = 'none';
      }
    });
    
    // Initialize the dashboard
    document.addEventListener('DOMContentLoaded', function() {
      
    });

    </script>
    </body>
    </html>