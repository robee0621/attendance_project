<?php
require_once __DIR__.'/../core/Model.php';
class Attendance extends Model {
  // Add attendance (time_in is 'HH:MM:SS')
  public function add($student_id, $course_id, $year_level, $date, $time_in, $cutoff_time) {
    // determine lateness (1 = late)
    $is_late = (strtotime($time_in) > strtotime($cutoff_time)) ? 1 : 0;

    $stmt = $this->db->prepare("
      INSERT INTO attendance (student_id, course_id, year_level, `date`, time_in, is_late)
      VALUES (?,?,?,?,?,?)
    ");
    return $stmt->execute([$student_id, $course_id, $year_level, $date, $time_in, $is_late]);
  }

  public function markTimeOut($student_id, $date, $time_out) {
    $stmt = $this->db->prepare("UPDATE attendance SET time_out = ? WHERE student_id = ? AND `date` = ?");
    return $stmt->execute([$time_out, $student_id, $date]);
  }

  public function filterByCourseYear($course_id, $year_level, $from = null, $to = null) {
    $sql = "SELECT a.*, u.full_name, c.code as course_code FROM attendance a
            JOIN users u ON a.student_id = u.id
            JOIN courses c ON a.course_id = c.id
            WHERE a.course_id = ? AND a.year_level = ?";
    $params = [$course_id, $year_level];
    if ($from) {
      $sql .= " AND a.date >= ?";
      $params[] = $from;
    }
    if ($to) {
      $sql .= " AND a.date <= ?";
      $params[] = $to;
    }
    $sql .= " ORDER BY a.date DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
  }
}
