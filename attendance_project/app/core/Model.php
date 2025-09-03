<?php
abstract class Model {
  protected $db;
  public function __construct() {
    $config = require __DIR__ . '/../../config.php';
    $this->db = Database::getInstance($config['db'])->pdo();
  }
}
