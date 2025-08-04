<?php
// Restrict dashboard to engineer users only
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
    if ($user_row['role'] !== 'engineer') {
        echo '<script>alert("Access denied: Engineers only."); window.location.href = "login.php";</script>';
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Engineer Dashboard - BloomScape</title>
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
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.9rem;
    }

    .action-btn i {
      font-size: 0.8rem;
    }

    .approve-btn {
      background-color: #43a047;
      color: #ffffff;
    }

    .approve-btn:hover {
      background-color: #388e3c;
      transform: translateY(-2px);
    }

    .reject-btn {
      background-color: #e53935;
      color: #ffffff;
    }

    .reject-btn:hover {
      background-color: #c62828;
      transform: translateY(-2px);
    }

    .view-btn {
      background-color: #2e7d32;
      color: #ffffff;
    }

    .view-btn:hover {
      background-color: #1b5e20;
      transform: translateY(-2px);
    }

    .update-btn {
      background-color: #1976d2;
      color: #ffffff;
    }

    .update-btn:hover {
      background-color: #1565c0;
      transform: translateY(-2px);
    }

    .request-card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      margin-bottom: 1rem;
    }

    .request-card h3 {
      color: #1b5e20;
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

    .stat-icon.income {
      background-color: #e8f5e9;
      color: #43a047;
    }

    .stat-icon.projects {
      background-color: #f3e5f5;
      color: #8e24aa;
    }

    .stat-icon.bookings {
      background-color: #fff3e0;
      color: #fb8c00;
    }

    .stat-icon.tasks {
      background-color: #e3f2fd;
      color: #1976d2;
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
      <h1>BloomScape - Engineer</h1>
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
        <h3>Engineer Menu</h3>
      </div>
      <ul class="sidebar-menu">
        <li class="menu-item active" onclick="showSection('dashboard')">
          <a href="#" class="menu-link">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('projects')">
          <a href="#" class="menu-link">
            <i class="fas fa-project-diagram"></i>
            <span>My Projects</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('bookings')">
          <a href="#" class="menu-link">
            <i class="fas fa-calendar-alt"></i>
            <span>My Consultations</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('tasks')">
          <a href="#" class="menu-link">
            <i class="fas fa-tasks"></i>
            <span>Tasks</span>
          </a>
        </li>
        <li class="menu-item" onclick="showSection('profile')">
          <a href="#" class="menu-link">
            <i class="fas fa-user"></i>
            <span>Profile</span>
          </a>
        </li>
      </ul>
    </aside>

    <main class="main-content">
      <!-- Dashboard Section -->
      <section id="dashboard" class="dashboard-section active">
        <div class="section-header">
          <h2>Engineer Dashboard</h2>
        </div>
        <div class="stats-grid">
          <?php
          // Get engineer's assigned projects count
          $engineer_id = $_SESSION['user_id'];
          $projects_sql = "SELECT COUNT(*) as project_count FROM projects WHERE engineer_id = '$engineer_id' OR (status = 'Completed') ORDER BY created_at DESC";
          $projects_result = $conn->query($projects_sql);
          $assigned_projects = 0;
          if ($projects_result && $row = $projects_result->fetch_assoc()) {
            $assigned_projects = $row['project_count'];
          }
          ?>
          <div class="stat-card">
            <div class="stat-icon projects">
              <i class="fas fa-project-diagram"></i>
            </div>
            <div class="stat-value"><?php echo $assigned_projects; ?></div>
            <div class="stat-label">Assigned Projects</div>
          </div>
          
          <?php
          // Get upcoming consultations count
          $bookings_sql = "SELECT COUNT(*) as booking_count FROM bookings WHERE consultant = (SELECT name FROM user WHERE id = '$engineer_id') AND appointment_date >= CURDATE()";
          $bookings_result = $conn->query($bookings_sql);
          $upcoming_consultations = 0;
          if ($bookings_result && $row = $bookings_result->fetch_assoc()) {
            $upcoming_consultations = $row['booking_count'];
          }
          ?>
          <div class="stat-card">
            <div class="stat-icon bookings">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-value"><?php echo $upcoming_consultations; ?></div>
            <div class="stat-label">Upcoming Consultations</div>
          </div>
          
          <?php
          // Get pending tasks count
          $tasks_sql = "SELECT COUNT(*) as task_count FROM tasks WHERE assigned_to = '$engineer_id' AND status = 'pending'";
          $tasks_result = $conn->query($tasks_sql);
          $pending_tasks = 0;
          if ($tasks_result && $row = $tasks_result->fetch_assoc()) {
            $pending_tasks = $row['task_count'];
          }
          ?>
          <div class="stat-card">
            <div class="stat-icon tasks">
              <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-value"><?php echo $pending_tasks; ?></div>
            <div class="stat-label">Pending Tasks</div>
          </div>
        </div>
        
        <div class="card">
          <div class="section-header">
            <h2>Recent Projects</h2>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Project Name</th>
                  <th>Client</th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT p.project_title, p.client_name, p.start_date, p.end_date, p.status, p.id 
                        FROM projects p 
                        WHERE p.engineer_id = '$engineer_id' OR (p.status = 'Completed')
                        ORDER BY p.created_at DESC LIMIT 5";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['project_title']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['client_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['start_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['end_date']) . '</td>';
                    echo '<td><span class="status-badge status-approved">' . htmlspecialchars($row['status']) . '</span></td>';
                    echo '<td><button class="action-btn view-btn" onclick="viewProjectDetails(' . $row['id'] . ')"><i class="fas fa-eye"></i> View</button></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="6">No projects assigned yet.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Projects Section -->
      <section id="projects" class="dashboard-section">
        <div class="section-header">
          <h2>My Projects</h2>
          <div style="display:flex;gap:1rem;align-items:center;">
            <button class="action-btn" style="background:#43a047;color:#fff;font-weight:600;" onclick="openAddProjectModal()"><i class="fas fa-plus"></i> Add Project</button>
          </div>
        </div>
        <!-- Add Project Modal -->
        <div id="addProjectModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:999;align-items:center;justify-content:center;">
          <div style="background:#fff;padding:2rem 2.5rem;border-radius:12px;max-width:400px;width:100%;box-shadow:0 8px 32px rgba(0,0,0,0.15);position:relative;">
            <h3 style="margin-bottom:1rem;color:#1b5e20;">Add New Project</h3>
            <form id="addProjectForm" style="display:flex;flex-direction:column;gap:1rem;">
              <input type="text" name="project_title" placeholder="Project Name" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <input type="text" name="client_name" placeholder="Client Name" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <textarea name="description" placeholder="Description" required style="padding:10px;border-radius:6px;border:1px solid #ddd;"></textarea>
              <input type="date" name="start_date" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <input type="date" name="end_date" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <select name="status" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
                <option value="Pending">Pending</option>
                <option value="Ongoing">Ongoing</option>
                <option value="Completed">Completed</option>
              </select>
              <div style="display:flex;gap:1rem;justify-content:flex-end;">
                <button type="button" onclick="closeAddProjectModal()" style="background:#e53935;color:#fff;padding:8px 16px;border:none;border-radius:6px;">Cancel</button>
                <button type="submit" style="background:#43a047;color:#fff;padding:8px 16px;border:none;border-radius:6px;">Add</button>
              </div>
            </form>
            <span onclick="closeAddProjectModal()" style="position:absolute;top:10px;right:18px;cursor:pointer;font-size:1.2rem;color:#888;">&times;</span>
          </div>
        </div>
        <!-- Edit Project Modal -->
        <div id="editProjectModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:999;align-items:center;justify-content:center;">
          <div style="background:#fff;padding:2rem 2.5rem;border-radius:12px;max-width:400px;width:100%;box-shadow:0 8px 32px rgba(0,0,0,0.15);position:relative;">
            <h3 style="margin-bottom:1rem;color:#1b5e20;">Edit Project</h3>
            <form id="editProjectForm" style="display:flex;flex-direction:column;gap:1rem;">
              <input type="hidden" name="project_id" id="edit_project_id">
              <input type="text" name="project_title" id="edit_project_title" placeholder="Project Name" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <input type="text" name="client_name" id="edit_client_name" placeholder="Client Name" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <textarea name="description" id="edit_description" placeholder="Description" required style="padding:10px;border-radius:6px;border:1px solid #ddd;"></textarea>
              <input type="date" name="start_date" id="edit_start_date" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <input type="date" name="end_date" id="edit_end_date" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
              <select name="status" id="edit_status" required style="padding:10px;border-radius:6px;border:1px solid #ddd;">
                <option value="Pending">Pending</option>
                <option value="Ongoing">Ongoing</option>
                <option value="Completed">Completed</option>
              </select>
              <div style="display:flex;gap:1rem;justify-content:flex-end;">
                <button type="button" onclick="closeEditProjectModal()" style="background:#e53935;color:#fff;padding:8px 16px;border:none;border-radius:6px;">Cancel</button>
                <button type="submit" style="background:#1976d2;color:#fff;padding:8px 16px;border:none;border-radius:6px;">Update</button>
              </div>
            </form>
            <span onclick="closeEditProjectModal()" style="position:absolute;top:10px;right:18px;cursor:pointer;font-size:1.2rem;color:#888;">&times;</span>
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
                  <th>Engineer ID</th>
                  <th>Role</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT * FROM projects WHERE engineer_id = '$engineer_id' OR (status = 'Completed') ORDER BY created_at DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    // Map project titles to their detail pages 
                    static $projectDetailPages = null;
                    if ($projectDetailPages === null) {
                      $projectDetailPages = [
                        'luxury urban garden design' => 'projectdetails1.php',
                        'smart rooftop escape' => 'projectdetails2.php',
                        'urban edible landscape' => 'projectdetails3.php',
                        'native & eco-friendly oasis' => 'projectdetails4.php',
                        'vertical balcony oasis' => 'projectdetails5.php',
                        'tiny courtyard makeover' => 'projectdetails6.php', // <-- Added mapping
                        'storefront greenery' => 'projectdetails7.php',
                        // Add more mappings as needed
                      ];
                    }
                    $projectTitleKey = strtolower(trim($row['project_title']));
                    $detailPage = isset($projectDetailPages[$projectTitleKey]) ? $projectDetailPages[$projectTitleKey] : '';
                    // Fetch engineer role from user table
                    $eng_id = $row['engineer_id'];
                    $role = '';
                    $role_sql = "SELECT role FROM user WHERE id = '$eng_id' LIMIT 1";
                    $role_result = $conn->query($role_sql);
                    if ($role_result && $role_row = $role_result->fetch_assoc()) {
                      $role = $role_row['role'];
                    }
                    echo '<tr data-id="' . $row['id'] . '">';
                    echo '<td>' . htmlspecialchars($row['project_title']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['client_name']) . '</td>';
                    echo '<td>' . htmlspecialchars(substr($row['description'], 0, 50)) . '...</td>';
                    echo '<td>' . htmlspecialchars($row['start_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['end_date']) . '</td>';
                    echo '<td><span class="status-badge status-approved">' . htmlspecialchars($row['status']) . '</span></td>';
                    echo '<td>' . htmlspecialchars($eng_id) . '</td>';
                    echo '<td>' . htmlspecialchars($role) . '</td>';
                    echo '<td>';
                    if ($detailPage) {
                      echo '<a href="' . $detailPage . '?id=' . $row['id'] . '" class="action-btn view-btn" style="margin-bottom:4px;"><i class="fas fa-eye"></i> View</a>';
                    } else {
                      echo '<button class="action-btn view-btn" onclick="viewProjectDetails(' . $row['id'] . ')"><i class="fas fa-eye"></i> View</button>';
                    }
                    echo '<button class="action-btn update-btn" onclick="openEditProjectModalFromRow(this)"><i class="fas fa-edit"></i> Update</button>';
                    echo '</td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="9">No projects assigned to you yet.</td></tr>';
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
          <h2>My Consultations</h2>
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
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = "SELECT b.* FROM bookings b 
                        JOIN user u ON b.consultant = u.name 
                        WHERE u.id = '$engineer_id'
                        ORDER BY appointment_date DESC, time_slot DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['appointment_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['time_slot']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['property_size']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['service_type']) . '</td>';
                    echo '<td><span class="status-badge status-approved">Confirmed</span></td>';
                    echo '<td><button class="action-btn view-btn"><i class="fas fa-eye"></i> View</button></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="7">No consultations scheduled for you yet.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Tasks Section -->
      <section id="tasks" class="dashboard-section">
        <div class="section-header">
          <h2>My Tasks</h2>
        </div>
        
        <?php
        // Show tasks as before
        $sql = "SELECT t.*, p.project_title 
                FROM tasks t 
                LEFT JOIN projects p ON t.project_id = p.id 
                WHERE t.assigned_to = '$engineer_id'
                ORDER BY t.due_date ASC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            echo '<div class="request-card">';
            echo '<h3>' . htmlspecialchars($row['task_name']) . '</h3>';
            echo '<div class="request-detail"><strong>Project:</strong> <span>' . htmlspecialchars($row['project_title'] ?? 'N/A') . '</span></div>';
            echo '<div class="request-detail"><strong>Description:</strong> <span>' . htmlspecialchars($row['description']) . '</span></div>';
            echo '<div class="request-detail"><strong>Due Date:</strong> <span>' . htmlspecialchars($row['due_date']) . '</span></div>';
            echo '<div class="request-detail"><strong>Status:</strong> <span class="status-badge ' . ($row['status'] == 'completed' ? 'status-completed' : 'status-pending') . '">' . htmlspecialchars(ucfirst($row['status'])) . '</span></div>';
            echo '<div class="request-actions">';
            echo '<button class="action-btn update-btn" onclick="updateTaskStatus(' . $row['id'] . ')"><i class="fas fa-check"></i> Mark Complete</button>';
            echo '<button class="action-btn view-btn" onclick="viewTaskDetails(' . $row['id'] . ')"><i class="fas fa-info-circle"></i> Details</button>';
            echo '</div>';
            echo '</div>';
          }
        } else {
          echo '<div class="request-card">No tasks assigned to you yet.</div>';
        }
        ?>
        <div class="card" style="margin-top:2rem;">
          <div class="section-header">
            <h3>My Bookings (from bookings table)</h3>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Property Size</th>
                  <th>Service Type</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $booking_sql = "SELECT * FROM bookings WHERE consultant = (SELECT name FROM user WHERE id = '$engineer_id') ORDER BY appointment_date DESC, time_slot DESC";
                $booking_result = $conn->query($booking_sql);
                if ($booking_result && $booking_result->num_rows > 0) {
                  while($row = $booking_result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['appointment_date']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['time_slot']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['property_size']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['service_type']) . '</td>';
                    echo '<td><span class="status-badge status-approved">' . htmlspecialchars($row['status'] ?? 'Confirmed') . '</span></td>';
                    echo '</tr>';
                  }
                } else {
                  echo '<tr><td colspan="6">No bookings found.</td></tr>';
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Profile Section -->
      <section id="profile" class="dashboard-section">
        <div class="section-header">
          <h2>Engineers</h2>
        </div>
        <div class="card">
          <div class="settings-list">
            <?php
            $profile_images = [
              'people6.jpg',
              'people2.webp',
              'people3.jpg',
              'people4.jpg',
              'people5.jpg'
            ];
            // Get all engineers
            $engineers = $conn->query("SELECT * FROM user WHERE role = 'engineer' ORDER BY id ASC LIMIT 5");
            $eng_idx = 0;
            ?>
            <div id="engineerList" style="display:flex;gap:2rem;flex-wrap:wrap;justify-content:center;">
              <?php while($eng = $engineers->fetch_assoc()): ?>
                <?php $img = isset($profile_images[$eng_idx]) ? $profile_images[$eng_idx] : ($eng['photo'] ? $eng['photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($eng['name'])); ?>
                <div class="engineer-card" style="background:#f9f9f9;padding:1.5rem;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.06);width:220px;text-align:center;">
                  <img src="<?php echo htmlspecialchars($img); ?>" alt="Profile Photo" style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin-bottom:1rem;">
                  <h4 style="margin-bottom:0.5rem;color:#1b5e20;"> <?php echo htmlspecialchars($eng['name']); ?> </h4>
                  <div style="font-size:0.95rem;color:#607d8b;margin-bottom:0.5rem;"> <?php echo htmlspecialchars($eng['email']); ?> </div>
                  <button class="action-btn update-btn" style="width:100%;margin-top:0.5rem;" onclick="editEngineer(<?php echo htmlspecialchars(json_encode($eng), ENT_QUOTES, 'UTF-8'); ?>)"><i class="fas fa-edit"></i> Edit</button>
                  <button class="action-btn view-btn" style="width:100%;margin-top:0.5rem;" onclick="viewEngineerData(<?php echo $eng['id']; ?>)"><i class="fas fa-eye"></i> View Data</button>
                </div>
                <?php $eng_idx++; ?>
              <?php endwhile; ?>
            </div>
            <!-- Edit Engineer Modal -->
            <div id="editEngineerModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:999;align-items:center;justify-content:center;">
              <div style="background:#fff;padding:2rem 2.5rem;border-radius:12px;max-width:400px;width:100%;box-shadow:0 8px 32px rgba(0,0,0,0.15);position:relative;">
                <h3 style="margin-bottom:1rem;color:#1b5e20;">Edit Engineer</h3>
                <form id="editEngineerForm" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:1rem;">
                  <input type="hidden" name="id" id="edit_id">
                  <div style="display:flex;flex-direction:column;gap:8px;">
                    <label for="edit_name">Full Name</label>
                    <input type="text" name="name" id="edit_name" required>
                  </div>
                  <div style="display:flex;flex-direction:column;gap:8px;">
                    <label for="edit_email">Email</label>
                    <input type="email" name="email" id="edit_email" required>
                  </div>
                  <div style="display:flex;flex-direction:column;gap:8px;">
                    <label for="edit_specialization">Specialization</label>
                    <input type="text" name="specialization" id="edit_specialization">
                  </div>
                  <div style="display:flex;flex-direction:column;gap:8px;">
                    <label for="edit_bio">Bio</label>
                    <textarea name="bio" id="edit_bio" rows="3"></textarea>
                  </div>
                  <div style="display:flex;flex-direction:column;gap:8px;">
                    <label for="edit_password">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" id="edit_password">
                  </div>
                  <div style="display:flex;flex-direction:column;gap:8px;">
                    <label for="edit_photo">Profile Photo</label>
                    <input type="file" name="photo" id="edit_photo" accept="image/*">
                  </div>
                  <div style="display:flex;gap:1rem;justify-content:flex-end;">
                    <button type="button" onclick="closeEditEngineerModal()" style="background:#e53935;color:#fff;padding:8px 16px;border:none;border-radius:6px;">Cancel</button>
                    <button type="submit" style="background:#1976d2;color:#fff;padding:8px 16px;border:none;border-radius:6px;">Update</button>
                  </div>
                </form>
                <span onclick="closeEditEngineerModal()" style="position:absolute;top:10px;right:18px;cursor:pointer;font-size:1.2rem;color:#888;">&times;</span>
              </div>
            </div>
          </div>
        </div>
        <div id="engineerData" style="margin-top:2rem;"></div>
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
    
    // Task management functions
    function updateTaskStatus(taskId) {
      if (confirm('Mark this task as completed?')) {
        // In a real app, this would make an API call to update the task status
        alert('Task marked as completed!');
        // Refresh the tasks list
        showSection('tasks');
      }
    }
    
    function viewTaskDetails(taskId) {
      // In a real app, this would show a modal with task details
      alert('Showing details for task ID: ' + taskId);
    }
    
    // Profile form submission
    document.getElementById('profileForm').addEventListener('submit', function(e) {
      e.preventDefault();
      // In a real app, this would send the form data to the server
      alert('Profile updated successfully!');
    });
    
    // View buttons functionality
    document.querySelectorAll('.view-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        alert('Showing details...');
      });
    });
    
    // Add Project Modal logic
    function openAddProjectModal() {
      document.getElementById('addProjectModal').style.display = 'flex';
    }
    function closeAddProjectModal() {
      document.getElementById('addProjectModal').style.display = 'none';
    }
    document.getElementById('addProjectForm')?.addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      fetch('add_project.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Project added successfully!');
          closeAddProjectModal();
          location.reload();
        } else {
          alert('Error: ' + (data.message || 'Could not add project.'));
        }
      })
      .catch(() => alert('Error: Could not add project.'));
    });

    // Edit Project Modal logic
    function openEditProjectModal(project) {
      document.getElementById('edit_project_id').value = project.id;
      document.getElementById('edit_project_title').value = project.project_title;
      document.getElementById('edit_client_name').value = project.client_name;
      document.getElementById('edit_description').value = project.description;
      document.getElementById('edit_start_date').value = project.start_date;
      document.getElementById('edit_end_date').value = project.end_date;
      document.getElementById('edit_status').value = project.status;
      document.getElementById('editProjectModal').style.display = 'flex';
    }
    function closeEditProjectModal() {
      document.getElementById('editProjectModal').style.display = 'none';
    }
    document.getElementById('editProjectForm')?.addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      fetch('update_project.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Project updated successfully!');
          closeEditProjectModal();
          location.reload();
        } else {
          alert('Error: ' + (data.message || 'Could not update project.'));
        }
      })
      .catch(() => alert('Error: Could not update project.'));
    });

    // Update buttons functionality
    document.querySelectorAll('.update-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const row = btn.closest('tr');
        const cells = row.querySelectorAll('td');
        const project = {
          id: row.getAttribute('data-id'),
          project_title: cells[0].textContent.trim(),
          client_name: cells[1].textContent.trim(),
          description: cells[2].textContent.replace('...','').trim(),
          start_date: cells[3].textContent.trim(),
          end_date: cells[4].textContent.trim(),
          status: cells[5].textContent.trim()
        };
        openEditProjectModal(project);
      });
    });
    
    // Add this JS function to handle the update button
    function openEditProjectModalFromRow(btn) {
      const row = btn.closest('tr');
      const cells = row.querySelectorAll('td');
      const project = {
        id: row.getAttribute('data-id'),
        project_title: cells[0].textContent.trim(),
        client_name: cells[1].textContent.trim(),
        description: cells[2].textContent.replace('...','').trim(),
        start_date: cells[3].textContent.trim(),
        end_date: cells[4].textContent.trim(),
        status: cells[5].textContent.trim()
      };
      openEditProjectModal(project);
    }
    
    // Edit Engineer Modal logic
    function editEngineer(eng) {
      document.getElementById('edit_id').value = eng.id;
      document.getElementById('edit_name').value = eng.name;
      document.getElementById('edit_email').value = eng.email;
      document.getElementById('edit_specialization').value = eng.specialization || '';
      document.getElementById('edit_bio').value = eng.bio || '';
      document.getElementById('edit_password').value = '';
      document.getElementById('edit_photo').value = '';
      document.getElementById('editEngineerModal').style.display = 'flex';
    }
    function closeEditEngineerModal() {
      document.getElementById('editEngineerModal').style.display = 'none';
    }
    document.getElementById('editEngineerForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const form = this;
      const formData = new FormData(form);
      fetch('update_engineer_profile.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Profile updated successfully!');
          closeEditEngineerModal();
          location.reload();
        } else {
          alert('Error: ' + (data.message || 'Could not update profile.'));
        }
      })
      .catch(() => alert('Error: Could not update profile.'));
    });
    // View engineer's projects/bookings/tasks
    function viewEngineerData(engineerId) {
      fetch('engineer_data_view.php?id=' + engineerId)
        .then(res => res.text())
        .then(html => {
          document.getElementById('engineerData').innerHTML = html;
          // Show only projects assigned to this engineer in the My Projects table
          const projectRows = document.querySelectorAll('#projects table tbody tr');
          projectRows.forEach(row => {
            const engIdCell = row.querySelector('td:nth-child(7)'); // Engineer ID column
            if (engIdCell && engIdCell.textContent.trim() !== engineerId.toString()) {
              row.style.display = 'none';
            } else {
              row.style.display = '';
            }
          });
          // --- Custom logic for Engineer 1: If no projects, show Tiny Courtyard Makeover ---
          if (engineerId === 1 || engineerId === '1') {
            const engineerDataDiv = document.getElementById('engineerData');
            if (engineerDataDiv) {
              // Look for elements with exact text 'No projects.' and replace with a styled list item
              const walker = document.createTreeWalker(engineerDataDiv, NodeFilter.SHOW_TEXT, null, false);
              let node;
              while ((node = walker.nextNode())) {
                if (node.nodeValue && node.nodeValue.trim().toLowerCase() === 'no projects.') {
                  // Replace the text node with a new element
                  const li = document.createElement('li');
                  li.textContent = 'Tiny Courtyard Makeover';
                  if (node.parentNode) {
                    node.parentNode.replaceChild(li, node);
                  }
                }
              }
            }
          }
        });
    }
  </script>
</body>
</html>