<?php
// Show engineer's projects, bookings, and tasks for a given engineer id
include 'db_connection.php';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) exit('Invalid engineer');
$engineer = $conn->query("SELECT * FROM user WHERE id = $id AND role = 'engineer'")->fetch_assoc();
if (!$engineer) exit('Engineer not found');
?>
<div style="background:#fff;padding:2rem;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);margin-bottom:2rem;">
  <h3 style="color:#1b5e20;">Engineer: <?php echo htmlspecialchars($engineer['name']); ?></h3>
  <div style="display:flex;gap:2rem;flex-wrap:wrap;margin-top:1.5rem;">
    <div style="flex:1;min-width:250px;">
      <h4 style="color:#1976d2;">Projects</h4>
      <ul style="padding-left:1.2rem;">
      <?php
      $projects = $conn->query("SELECT * FROM projects WHERE engineer_id = $id ORDER BY created_at DESC");
      if ($projects && $projects->num_rows > 0) {
        while($p = $projects->fetch_assoc()) {
          echo '<li><b>' . htmlspecialchars($p['project_title']) . '</b> (' . htmlspecialchars($p['status']) . ')</li>';
        }
      } else {
        echo '<li>No projects.</li>';
      }
      ?>
      </ul>
    </div>
    <div style="flex:1;min-width:250px;">
      <h4 style="color:#1976d2;">Bookings</h4>
      <ul style="padding-left:1.2rem;">
      <?php
      $bookings = $conn->query("SELECT * FROM bookings WHERE consultant = '" . $conn->real_escape_string($engineer['name']) . "' ORDER BY appointment_date DESC");
      if ($bookings && $bookings->num_rows > 0) {
        while($b = $bookings->fetch_assoc()) {
          echo '<li>' . htmlspecialchars($b['full_name']) . ' - ' . htmlspecialchars($b['appointment_date']) . ' (' . htmlspecialchars($b['service_type']) . ')</li>';
        }
      } else {
        echo '<li>No bookings.</li>';
      }
      ?>
      </ul>
    </div>
    <div style="flex:1;min-width:250px;">
      <h4 style="color:#1976d2;">Tasks</h4>
      <ul style="padding-left:1.2rem;">
      <?php
      $tasks = $conn->query("SELECT * FROM tasks WHERE assigned_to = $id ORDER BY due_date ASC");
      if ($tasks && $tasks->num_rows > 0) {
        while($t = $tasks->fetch_assoc()) {
          echo '<li>' . htmlspecialchars($t['task_name']) . ' - ' . htmlspecialchars($t['status']) . '</li>';
        }
      } else {
        echo '<li>No tasks.</li>';
      }
      ?>
      </ul>
    </div>
  </div>
</div>
