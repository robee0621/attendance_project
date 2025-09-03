<?php
require_once __DIR__.'/../models/Course.php';
require_once __DIR__.'/../models/Attendance.php';

class AdminController {
  private $courseModel;
  private $attendanceModel;
  public function __construct() {
    $this->courseModel = new Course();
    $this->attendanceModel = new Attendance();
  }

  public function addCourse($code, $name) {
    return $this->courseModel->create($code, $name);
  }
  public function editCourse($id,$code,$name) {
    return $this->courseModel->update($id,$code,$name);
  }

  // Check attendances by course + year level (optionally date range)
  public function checkAttendance($course_id, $year_level, $from = null, $to = null) {
    return $this->attendanceModel->filterByCourseYear($course_id, $year_level, $from, $to);
  }
}
