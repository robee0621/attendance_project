<?php
require_once __DIR__.'/../core/Model.php';
class Course extends Model {
  public function all() {
    $q = $this->db->query("SELECT * FROM courses ORDER BY name");
    return $q->fetchAll();
  }
  public function find($id) {
    $q = $this->db->prepare("SELECT * FROM courses WHERE id = ?");
    $q->execute([$id]);
    return $q->fetch();
  }
  public function create($code, $name) {
    $q = $this->db->prepare("INSERT INTO courses (code,name) VALUES (?,?)");
    return $q->execute([$code, $name]);
  }
  public function update($id, $code, $name) {
    $q = $this->db->prepare("UPDATE courses SET code=?, name=? WHERE id=?");
    return $q->execute([$code,$name,$id]);
  }
}
