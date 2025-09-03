<?php
require_once __DIR__.'/../core/Model.php';
class User extends Model {
  public function findByUsername($username) {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    return $stmt->fetch();
  }
  public function create($username, $passwordHash, $role, $fullName, $course_id = null, $year_level = null) {
    $stmt = $this->db->prepare("INSERT INTO users (username,password,role,full_name,course_id,year_level) VALUES (?,?,?,?,?,?)");
    return $stmt->execute([$username, $passwordHash, $role, $fullName, $course_id, $year_level]);
  }
  public function find($id) {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$id]); return $stmt->fetch();
  }
}
