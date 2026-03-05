<?php
class EmailVerification {
  private PDO $db;

  public function __construct() {
    $this->db = Database::pdo();
  }

  public function create(int $userId, string $token): void {
    $stmt = $this->db->prepare("
      INSERT INTO email_verifications (user_id, token, created_at)
      VALUES (?, ?, NOW())
    ");
    $stmt->execute([$userId, $token]);
  }

  public function findByToken(string $token): ?array {
    $stmt = $this->db->prepare("
      SELECT * FROM email_verifications
      WHERE token = ?
      LIMIT 1
    ");
    $stmt->execute([$token]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
  }

  public function deleteByUserId(int $userId): void {
    $stmt = $this->db->prepare("DELETE FROM email_verifications WHERE user_id = ?");
    $stmt->execute([$userId]);
  }
}