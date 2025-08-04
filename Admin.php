<?php
// Dashboard to admin users only and add default admin if not exists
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
    if ($user_row['role'] !== 'admin') {
        echo '<script>alert("Access denied: Admins only."); window.location.href = "login.php";</script>';
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}
// Add default admin user if not exists
$admin_email = 'admin@bloomscape.com';
$admin_exists = $conn->query("SELECT id FROM user WHERE email = '$admin_email' LIMIT 1");
if ($admin_exists && $admin_exists->num_rows === 0) {
    $admin_name = 'Admin';
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_role = 'admin';
    $conn->query("INSERT INTO user (name, email, password, role, created_at) VALUES ('$admin_name', '$admin_email', '$admin_password', '$admin_role', NOW())");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - BloomScape</title>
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
      background-color:  #f5f5f5;
      color:  #607d8b;
      line-height: 1.6;
    }

    .dashboard-header {
      background: linear-gradient(135deg, #1b5e20,  #2e7d32);
      color:#ffffff;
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
      color:  #ffffff;
      font-size: 1.2rem;
      cursor: pointer;
    }

    .notification-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background-color:  #ff9800;
      color:  #ffffff;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      font-size: 0.7rem;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logout-btn {
      background-color:  #e53935;
      border: none;
      color: #ffffff;
      padding: 0.6rem 1.2rem;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition:  all 0.3s ease;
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
      background-color:  #ffffff;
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
      color: : #607d8b;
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
      color:  #2e7d32;
    }

    .menu-item:hover .menu-link,
    .menu-item.active .menu-link {
      background-color: #a5d6a7;
      color:  #1b5e20;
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
      color:  #1b5e20;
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
      color:: #607d8b;
    }

    .card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow:  0 4px 12px rgba(0, 0, 0, 0.08);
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
      color:  #1b5e20;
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

    .status-completed {
      background-color: #e8f5e9;
      color: #43a047;
    }

    .status-approved {
      background-color: #e3f2fd;
      color: #1976d2;
    }

    .action-btn {
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 500;
      transition:all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9rem;
    }

    .action-btn i {
      font-size: 0.8rem;
    }

    .approve-btn {
      background-color:  #43a047;
      color:  #ffffff;
    }

    .approve-btn:hover {
      background-color: #388e3c;
      transform: translateY(-2px);
    }

    .reject-btn {
      background-color:  #e53935;
      color:  #ffffff;
    }

    .reject-btn:hover {
      background-color: #c62828;
      transform: translateY(-2px);
    }

    .view-btn {
      background-color: #2e7d32
      color:  #ffffff;
    }

    .view-btn:hover {
      background-color: #1b5e20;
      transform: translateY(-2px);
    }

    .request-card {
      background-color:  #ffffff;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow:  0 4px 12px rgba(0, 0, 0, 0.08);
      margin-bottom: 1rem;
    }

    .request-card h3 {
      color:  #1b5e20;
      margin-bottom: 0.5rem;
    }

    .request-detail {
      display: flex;
      margin-bottom: 0.5rem;
    }

    .request-detail strong {
      min-width: 120px;
      color: #607d8b;
    }

    .request-actions {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-top: 1.5rem;
    }

    .stat-card {
      background-color:  #ffffff;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow:  0 4px 12px rgba(0, 0, 0, 0.08);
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

    .stat-icon.income {
      background-color: #e8f5e9;
      color:  #43a047;
    }

    .stat-icon.users {
      background-color: #e3f2fd;
      color: #1976d2;
    }

    .stat-icon.projects {
      background-color: #f3e5f5;
      color: #8e24aa;
    }

    .stat-icon.bookings {
      background-color: #fff3e0;
      color: #fb8c00;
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
      
      .user-controls {
        width: 100%;
        justify-content: space-between;
      }
      
      .search-bar {
        width: 100%;
        margin-top: 1rem;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <header class="dashboard-header">
    <div class="header-title">
      <div class="logo"> 
        <i class="fas fa-leaf"></i></div>
      <h1>BloomScape</h1>
    </div>
    <div class="user-controls">
      <div class="notification-bell">
        <i class="fas fa-bell"></i>
        <span class="notification-badge">3</span>
      </div>
      <button class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
        Logout
      </button>
    </div>
  </header>

  <div class="dashboard-container">
    <aside class="sidebar">
      <div class="sidebar-header">
        <h3>Main Menu</h3>
      </div>
      <ul class="sidebar-menu">
        <li class="menu-item active" onclick="showSection('dashboard')">
          <a href="#" class="menu-link">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('users')">
          <a href="#" class="menu-link">
            <i class="fas fa-users"></i>
            <span>Users</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('engineers')">
          <a href="#" class="menu-link">
            <i class="fas fa-user-cog"></i>
            <span>Engineers</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('projects')">
          <a href="#" class="menu-link">
            <i class="fas fa-project-diagram"></i>
            <span>Projects</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('bookings')">
          <a href="#" class="menu-link">
            <i class="fas fa-calendar-alt"></i>
            <span>Bookings</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('income')">
          <a href="#" class="menu-link">
            <i class="fas fa-chart-line"></i>
            <span>Income</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('settings')">
          <a href="#" class="menu-link">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
          </a>
        </li>
      </ul>
    </aside>

    <main class="main-content">
      <!-- Dashboard Section -->
      <section id="dashboard" class="dashboard-section active">
        <div class="section-header">
          <h2>Dashboard Overview</h2>
          <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search...">
          </div>
        </div>
        <div class="stats-grid">
          <?php
          // Total Income එක income section එකෙන් reuse කරන්න
          $total_sql = "SELECT SUM(amount) as total_payments FROM payments";
          $total_result = $conn->query($total_sql);
          $dashboard_total_payments = 0;
          if ($total_result && $row = $total_result->fetch_assoc()) {
            $dashboard_total_payments = $row['total_payments'];
          }
          ?>
          <div class="stat-card">
            <div class="stat-icon income">
              <i class="fas fa-rupee-sign"></i>
            </div>
            <div class="stat-value">Rs. <?php echo number_format($dashboard_total_payments, 2); ?></div>
            <div class="stat-label">Total Income</div>
          </div>
          
          <div class="stat-card">
            <div class="stat-icon users">
              <i class="fas fa-users"></i>
            </div>
            <?php
            // Active Users count from user table
            $users_sql = "SELECT COUNT(*) as user_count FROM user";
            $users_result = $conn->query($users_sql);
            $active_users = 0;
            if ($users_result && $row = $users_result->fetch_assoc()) {
              $active_users = $row['user_count'];
            }
            ?>
            <div class="stat-value"><?php echo $active_users; ?></div>
            <div class="stat-label">Active Users</div>
          </div>
          
          <div class="stat-card">
            <div class="stat-icon projects">
              <i class="fas fa-project-diagram"></i>
            </div>
            <?php
            // Active Projects count from projects table
            $projects_sql = "SELECT COUNT(*) as project_count FROM projects";
            $projects_result = $conn->query($projects_sql);
            $active_projects = 0;
            if ($projects_result && $row = $projects_result->fetch_assoc()) {
              $active_projects = $row['project_count'];
            }
            ?>
            <div class="stat-value"><?php echo $active_projects; ?></div>
            <div class="stat-label">Active Projects</div>
          </div>
          
          <div class="stat-card">
            <div class="stat-icon bookings">
              <i class="fas fa-calendar-check"></i>
            </div>
            <?php
            // Upcoming Bookings count from bookings table
            $bookings_sql = "SELECT COUNT(*) as booking_count FROM bookings";
            $bookings_result = $conn->query($bookings_sql);
            $upcoming_bookings = 0;
            if ($bookings_result && $row = $bookings_result->fetch_assoc()) {
              $upcoming_bookings = $row['booking_count'];
            }
            ?>
            <div class="stat-value"><?php echo $upcoming_bookings; ?></div>
            <div class="stat-label">Upcoming Bookings</div>
          </div>
        </div>
        
        <div class="card">
          <div class="section-header">
            <h2>Recent Activity</h2>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>User</th>
                  <th>Activity</th>
                  <th>Project</th>
                  <th>Time</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT u.name as user, 'Created Project' as activity, p.project_title as project, p.created_at as time, p.status as status FROM projects p JOIN user u ON p.client_name = u.name ORDER BY p.created_at DESC LIMIT 10";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['user']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['activity']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['project']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['time']) . '</td>';
                    echo '<td><span class=\'status-badge status-approved\'>' . htmlspecialchars($row['status']) . '</span></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="5">No recent activity found.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Users Section -->
      <section id="users" class="dashboard-section">
        <div class="section-header">
          <h2>User Management</h2>
          <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search users...">
          </div>
        </div>
        
        <div class="card">
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Join Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT name, email, role, created_at FROM user ORDER BY created_at DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                    echo '<td>' . htmlspecialchars(ucfirst($row['role'])) . '</td>';
                    echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                    echo '<td><span class=\'status-badge status-approved\'>Active</span></td>';
                    echo '<td><button class=\'action-btn view-btn\'><i class=\'fas fa-eye\'></i> View</button></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="6">No users found.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Engineers Section -->
      <section id="engineers" class="dashboard-section">
        <div class="section-header">
          <h2>Currently Available Engineers</h2>
          <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search engineers...">
          </div>
        </div>
        <?php
        $sql = "SELECT name, email, created_at FROM user WHERE role = 'engineer' ORDER BY created_at DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            echo '<div class="request-card">';
            echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
            echo '<div class="request-detail"><strong>Email:</strong> <span>' . htmlspecialchars($row['email']) . '</span></div>';
            echo '<div class="request-detail"><strong>Joined On:</strong> <span>' . htmlspecialchars($row['created_at']) . '</span></div>';
            echo '</div>';
          }
        } else {
          echo '<div class="request-card">No engineers found.</div>';
        }
        ?>
      </section>

      <!-- Projects Section -->
      <section id="projects" class="dashboard-section">
        <div class="section-header">
          <h2>Project Management</h2>
          <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search projects...">
          </div>
        </div>
        <div class="card">
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Project Name</th>
                  <th>Client</th>
                  <th>Description</th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Status</th>
                  <th>Created At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT * FROM projects ORDER BY created_at DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['project_title']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['client_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['description']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['start_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['end_date']) . '</td>';
                    echo '<td><span class="status-badge status-approved">' . htmlspecialchars($row['status']) . '</span></td>';
                    echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                    echo '<td><button class="action-btn view-btn"><i class="fas fa-eye"></i> View</button></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="8">No projects found.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Bookings Section -->
      <section id="bookings" class="dashboard-section">
        <div class="section-header">
          <h2>Consultation Bookings</h2>
          <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search bookings...">
          </div>
        </div>
        
        <div class="card">
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Property Size</th>
                  <th>Service Type</th>
                  <th>Consultant</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT * FROM bookings ORDER BY appointment_date DESC, time_slot DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['appointment_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['time_slot']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['property_size']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['service_type']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['consultant']) . '</td>';
                    echo '<td><span class="status-badge status-approved">Confirmed</span></td>';
                    echo '<td><button class="action-btn view-btn"><i class="fas fa-eye"></i> View</button></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="8">No bookings found.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Income Section -->
      <section id="income" class="dashboard-section">
        <div class="section-header">
          <h2>Income Reports</h2>
          <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search transactions...">
          </div>
        </div>
        
        <div class="stats-grid">
          <?php
          // Total income count query
          $total_sql = "SELECT SUM(amount) as total_payments FROM payments";
          $total_result = $conn->query($total_sql);
          $total_payments = 0;
          if ($total_result && $row = $total_result->fetch_assoc()) {
            $total_payments = $row['total_payments'];
          }
          ?>
          <!-- Total Payments-->
          <div class="stat-card">
            <div class="stat-icon income">
              <i class="fas fa-rupee-sign"></i>
            </div>
            <div class="stat-value">Rs. <?php echo number_format($total_payments, 2); ?></div>
            <div class="stat-label">Total Income</div> 
          </div>
        </div>
        
        <div class="card">
          <div class="section-header">
            <h2>Recent Transactions</h2>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Client</th>
                  <th>Amount</th>
                  <th>Card Number</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT created_at, card_name, amount, card_number, status FROM payments ORDER BY created_at DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['card_name']) . '</td>';
                    echo '<td>Rs. ' . htmlspecialchars($row['amount']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['card_number']) . '</td>';
                    echo '<td><span class="status-badge status-completed">' . htmlspecialchars($row['status']) . '</span></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="5">No transactions found.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Settings Section -->
      <section id="settings" class="dashboard-section">
        <div class="section-header">
          <h2>Settings</h2>
        </div>
        <div class="card">
          <div class="settings-list">
            <form id="settingsForm" style="max-width:400px;margin:auto;display:flex;flex-direction:column;gap:24px;">
              <div style="display:flex;flex-direction:column;gap:8px;">
                <label for="site_title" style="font-weight:500;color:#1b5e20;">Site Title</label>
                <input type="text" id="site_title" name="site_title" value="<?php echo isset($_POST['site_title']) ? htmlspecialchars($_POST['site_title']) : 'BloomScape'; ?>" style="padding:12px 15px;border:1px solid #ddd;border-radius:6px;font-family:'Poppins',sans-serif;" />
              </div>
              <div style="display:flex;flex-direction:column;gap:8px;">
                <label for="admin_email" style="font-weight:500;color:#1b5e20;">Admin Email</label>
                <input type="email" id="admin_email" name="admin_email" value="<?php echo isset($_POST['admin_email']) ? htmlspecialchars($_POST['admin_email']) : 'admin@email.com'; ?>" style="padding:12px 15px;border:1px solid #ddd;border-radius:6px;font-family:'Poppins',sans-serif;" />
              </div>
              <div style="display:flex;flex-direction:column;gap:8px;">
                <label for="theme" style="font-weight:500;color:#1b5e20;">Theme</label>
                <select id="theme" name="theme" style="padding:12px 15px;border:1px solid #ddd;border-radius:6px;font-family:'Poppins',sans-serif;">
                  <option value="light">Light</option>
                  <option value="dark">Dark</option>
                </select>
              </div>
              <div style="display:flex;align-items:center;gap:10px;">
                <input type="checkbox" id="notifications" name="notifications" value="1" <?php echo isset($_POST['notifications']) ? 'checked' : ''; ?> style="width:18px;height:18px;" />
                <label for="notifications" style="font-weight:500;color:#1b5e20;">Enable Notifications</label>
              </div>
              <button type="submit" class="action-btn" style="background:#2e7d32;color:#fff;font-weight:600;font-size:1rem;padding:12px 0;border-radius:8px;">Save Settings</button>
            </form>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script>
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
    
    // Approve/Reject buttons functionality
    document.querySelectorAll('.approve-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        alert('Engineer request approved!');
       
      });
    });
    
    document.querySelectorAll('.reject-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        if (confirm('Are you sure you want to reject this request?')) {
          alert('Engineer request rejected!');
          
        }
      });
    });
    
    // View buttons functionality
    document.querySelectorAll('.view-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        alert('Showing details...');
        
      });
    });
    // Theme switching logic
    function applyTheme(theme) {
      if (theme === 'dark') {
        document.body.style.background = '#23272f';
        document.body.style.color = '#e0e0e0';
        document.querySelector('.dashboard-header').style.background = 'linear-gradient(135deg,#23272f,#1b5e20)';
        document.querySelectorAll('.card,.sidebar,.stat-card').forEach(el => {
          el.style.background = '#2c313a';
          el.style.color = '#e0e0e0';
        });
        document.querySelectorAll('.dashboard-section').forEach(el => {
          el.style.background = '#23272f';
        });
      } else {
        document.body.style.background = '#f5f5f5';
        document.body.style.color = '#607d8b';
        document.querySelector('.dashboard-header').style.background = 'linear-gradient(135deg,#1b5e20,#2e7d32)';
        document.querySelectorAll('.card,.sidebar,.stat-card').forEach(el => {
          el.style.background = '#fff';
          el.style.color = '#607d8b';
        });
        document.querySelectorAll('.dashboard-section').forEach(el => {
          el.style.background = '#f5f5f5';
        });
      }
    }
    // On page load, set theme from localStorage
    document.addEventListener('DOMContentLoaded', function() {
      const savedTheme = localStorage.getItem('dashboardTheme') || 'light';
      document.getElementById('theme').value = savedTheme;
      applyTheme(savedTheme);
    });
    // Theme select change
    document.getElementById('theme').addEventListener('change', function() {
      const theme = this.value;
      localStorage.setItem('dashboardTheme', theme);
      applyTheme(theme);
    });
  </script>
</body>
</html>
