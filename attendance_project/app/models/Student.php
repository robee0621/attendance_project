<?php
require_once __DIR__.'/User.php';
class Student extends User {
  public function getAttendanceHistory($student_id) {
    $stmt = $this->db->prepare("
      SELECT a.*, c.code AS course_code, c.name AS course_name
      FROM attendance a
      JOIN courses c ON a.course_id = c.id
      WHERE a.student_id = ?
      ORDER BY a.date DESC
    ");
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
  }
}
