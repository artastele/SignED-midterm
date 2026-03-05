<?php
class OtpCode {
  private PDO $db;
  public function __construct() { $this->db = Database::pdo(); }

  public function upsert(int $userId, string $otp, string $expiresAt): void {
    // delete old OTPs for that user then insert new (simple)
    $del = $this->db->prepare("DELETE FROM otp_codes WHERE user_id=?");
    $del->execute([$userId]);

    $ins = $this->db->prepare("INSERT INTO otp_codes(user_id, otp_code, expires_at) VALUES(?,?,?)");
    $ins->execute([$userId, $otp, $expiresAt]);
  }

  public function validate(int $userId, string $otp): bool {
    $stmt = $this->db->prepare("SELECT * FROM otp_codes WHERE user_id=? AND otp_code=? LIMIT 1");
    $stmt->execute([$userId, $otp]);
    $row = $stmt->fetch();
    if (!$row) return false;

    return strtotime($row['expires_at']) >= time();
  }

  public function deleteByUserId(int $userId): void {
    $stmt = $this->db->prepare("DELETE FROM otp_codes WHERE user_id=?");
    $stmt->execute([$userId]);
  }
}