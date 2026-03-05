<?php
class User {
  private PDO $db;
  public function __construct() { $this->db = Database::pdo(); }

  public function create(string $fullname, string $email, string $hashedPassword): int {
    $stmt = $this->db->prepare("INSERT INTO users(fullname,email,password,is_verified) VALUES(?,?,?,0)");
    $stmt->execute([$fullname, $email, $hashedPassword]);
    return (int)$this->db->lastInsertId();
  }

  public function findByEmail(string $email): ?array {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

 public function findById(int $id) {
  $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
  $stmt->execute([$id]);
  return $stmt->fetch(PDO::FETCH_ASSOC);
}

  public function markVerified(int $userId): void {
    $stmt = $this->db->prepare("UPDATE users SET is_verified=1 WHERE id=?");
    $stmt->execute([$userId]);
  }
}