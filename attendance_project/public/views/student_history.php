<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container py-5">
  <h2>Attendance History</h2>
  <table class="table table-striped">
    <thead><tr><th>Date</th><th>Time In</th><th>Time Out</th><th>Course</th><th>Year</th><th>Late?</th></tr></thead>
    <tbody>
    <?php foreach($history as $r): ?>
      <tr>
        <td><?=htmlspecialchars($r['date'])?></td>
        <td><?=htmlspecialchars($r['time_in'])?></td>
        <td><?=htmlspecialchars($r['time_out'] ?? '-')?></td>
        <td><?=htmlspecialchars($r['course_code'].' '.$r['course_name'])?></td>
        <td><?=htmlspecialchars($r['year_level'])?></td>
        <td><?= $r['is_late'] ? '<span class="badge bg-danger'>Late</span>' : '<span class="badge bg-success'>On time</span>' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
