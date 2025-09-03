<?php
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../config.php';

$config = require __DIR__ . '/../config.php';
session_start();

$action = $_GET['action'] ?? 'home';

switch($action) {
  case 'register_student':
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $c = new AuthController();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $res = $c->registerStudent($_POST['username'], $_POST['password'], $_POST['full_name'], $_POST['course_id'], $_POST['year_level']);
      if ($res['success']) header('Location: index.php?action=login&msg=registered');
      else echo $res['message'];
    } else {
      include __DIR__.'/views/register_student.php';
    }
    break;

  case 'register_admin':
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $c = new AuthController();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $res = $c->registerAdmin($_POST['username'], $_POST['password'], $_POST['full_name']);
      if ($res['success']) header('Location: index.php?action=login&msg=admin_registered');
      else echo $res['message'];
    } else {
      include __DIR__.'/views/register_admin.php';
    }
    break;

  case 'login':
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    $c = new AuthController();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $res = $c->login($_POST['username'], $_POST['password']);
      if ($res['success']) header('Location: index.php?action=dashboard');
      else echo $res['message'];
    } else {
      include __DIR__.'/views/login.php';
    }
    break;

  case 'dashboard':
    $user = $_SESSION['user'] ?? null;
    if (!$user) { header('Location: index.php?action=login'); exit; }
    include __DIR__.'/views/dashboard.php';
    break;

  case 'student_file_attendance':
    require_once __DIR__ . '/../app/controllers/StudentController.php';
    $ctrl = new StudentController($config);
    $user = $_SESSION['user'] ?? null;
    if (!$user || $user['role'] !== 'student') { echo "Unauthorized"; exit; }
    if ($_SERVER['REQUEST_METHOD']=='POST') {
      $res = $ctrl->fileAttendance($user['id'], $user['course_id'], $user['year_level']);
      echo $res['success'] ? "Attendance recorded" : "Error: ".$res['message'];
    } else {
      include __DIR__.'/views/student_file_attendance.php';
    }
    break;

  case 'student_history':
    require_once __DIR__ . '/../app/controllers/StudentController.php';
    $ctrl = new StudentController($config);
    $user = $_SESSION['user'] ?? null;
    if (!$user || $user['role'] !== 'student') { echo "Unauthorized"; exit; }
    $history = $ctrl->viewHistory($user['id']);
    include __DIR__.'/views/student_history.php';
    break;

  case 'admin_add_course':
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $ctrl = new AdminController();
    $user = $_SESSION['user'] ?? null;
    if (!$user || $user['role'] !== 'admin') { echo "Unauthorized"; exit; }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $ctrl->addCourse($_POST['code'], $_POST['name']);
      header('Location: index.php?action=admin_dashboard');
    } else include __DIR__.'/views/admin_add_course.php';
    break;

  case 'admin_dashboard':
    $user = $_SESSION['user'] ?? null;
    if (!$user || $user['role'] !== 'admin') { echo "Unauthorized"; exit; }
    include __DIR__.'/views/admin_dashboard.php';
    break;

  case 'admin_check_attendance':
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    $ctrl = new AdminController();
    $user = $_SESSION['user'] ?? null;
    if (!$user || $user['role'] !== 'admin') { echo "Unauthorized"; exit; }
    $course_id = $_GET['course_id'] ?? null; $year_level = $_GET['year_level'] ?? null;
    $records = [];
    if ($course_id && $year_level) {
      $records = $ctrl->checkAttendance($course_id, $year_level, $_GET['from'] ?? null, $_GET['to'] ?? null);
    }
    include __DIR__.'/views/admin_check_attendance.php';
    break;

  case 'logout':
    session_start();
    session_destroy();
    header('Location: index.php?action=login');
    break;

  default:
    echo "<h2>Attendance System Home</h2>
          <ul>
            <li><a href='?action=register_student'>Register (Student)</a></li>
            <li><a href='?action=register_admin'>Register (Admin)</a></li>
            <li><a href='?action=login'>Login</a></li>
          </ul>";
}
