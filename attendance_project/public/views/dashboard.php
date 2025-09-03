<?php $user = $_SESSION['user']; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h2>Welcome, <?=htmlspecialchars($user['full_name'])?></h2>
  <?php if($user['role'] === 'student'): ?>
    <a class="btn btn-primary" href="?action=student_file_attendance">File Attendance</a>
    <a class="btn btn-secondary" href="?action=student_history">My History</a>
  <?php else: ?>
    <a class="btn btn-primary" href="?action=admin_dashboard">Admin Dashboard</a>
  <?php endif; ?>
  <a class="btn btn-link" href="?action=logout">Logout</a>
</div>
