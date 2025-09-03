<?php
require_once __DIR__.'/../../app/core/Database.php';
$config = require __DIR__.'/../../config.php';
$db = Database::getInstance($config['db'])->pdo();
$courses = $db->query("SELECT * FROM courses")->fetchAll();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h2>Admin: Check Attendance</h2>
  <form class="row g-2" method="get" action="">
    <input type="hidden" name="action" value="admin_check_attendance"/>
    <div class="col-md-4">
      <select name="course_id" class="form-select">
        <option value="">Select program</option>
        <?php foreach($courses as $c): ?>
          <option value="<?=$c['id']?>"><?=$c['code'].' - '.$c['name']?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <select name="year_level" class="form-select">
        <option value="">Year</option>
        <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option>
      </select>
    </div>
    <div class="col-md-2"><input type="date" name="from" class="form-control"></div>
    <div class="col-md-2"><input type="date" name="to" class="form-control"></div>
    <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
  </form>

  <?php if(!empty($records)): ?>
    <table class="table mt-3">
      <thead><tr><th>Name</th><th>Date</th><th>Time In</th><th>Late?</th></tr></thead>
      <tbody>
        <?php foreach($records as $r): ?>
          <tr>
            <td><?=htmlspecialchars($r['full_name'])?></td>
            <td><?=htmlspecialchars($r['date'])?></td>
            <td><?=htmlspecialchars($r['time_in'])?></td>
            <td><?= $r['is_late'] ? '<span class="badge bg-danger">Late</span>' : '<span class="badge bg-success">On time</span>' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
