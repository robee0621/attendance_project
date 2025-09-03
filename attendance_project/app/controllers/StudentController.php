<?php
require_once __DIR__.'/../models/Attendance.php';
require_once __DIR__.'/../models/Student.php';

class StudentController {
  private $attendanceModel;
  private $studentModel;
  private $config;
  public function __construct($config) {
    $this->attendanceModel = new Attendance();
    $this->studentModel = new Student();
    $this->config = $config;
  }

  // File attendance (time-in). Use server date/time or allow manual date/time in UI.
  public function fileAttendance($student_id, $course_id, $year_level, $date = null, $time_in = null) {
    $date = $date ?? date('Y-m-d');
    $time_in = $time_in ?? date('H:i:s');
    // check if already filed today
    $stmt = $this->attendanceModel->db->prepare("SELECT * FROM attendance WHERE student_id=? AND `date`=?");
    $stmt->execute([$student_id,$date]);
    if ($stmt->fetch()) {
      return ['success'=>false,'message'=>'Already filed attendance for today'];
    }
    $added = $this->attendanceModel->add($student_id, $course_id, $year_level, $date, $time_in, $this->config['cutoff_time']);
    return $added ? ['success'=>true] : ['success'=>false,'message'=>'DB error'];
  }

  public function viewHistory($student_id) {
    return $this->studentModel->getAttendanceHistory($student_id);
  }
}
