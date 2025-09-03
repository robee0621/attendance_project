<?php
require_once __DIR__.'/../../app/core/Database.php';
$config = require __DIR__.'/../../config.php';
$db = Database::getInstance($config['db'])->pdo();
$courses = $db->query("SELECT * FROM courses")->fetchAll();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h2>Register (Student)</h2>
  <form method="post" action="?action=register_student">
    <div class="mb-3"><label>Full name</label><input name="full_name" class="form-control" required></div>
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3">
      <label>Course/Program</label>
      <select name="course_id" class="form-select" required>
        <?php foreach($courses as $c): ?>
          <option value="<?=htmlspecialchars($c['id'])?>"><?=htmlspecialchars($c['code'].' - '.$c['name'])?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3"><label>Year Level</label>
      <select class="form-select" name="year_level" required>
        <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option>
      </select>
    </div>
    <button class="btn btn-success">Register</button>
  </form>
</div>
