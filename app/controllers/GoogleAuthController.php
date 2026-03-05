<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class GoogleAuthController extends Controller {

  private function googleClient(): Google\Client {
    $g = require __DIR__ . '/../../config/google.php';

    $client = new Google\Client();
    $client->setClientId($g['client_id']);
    $client->setClientSecret($g['client_secret']);
    $client->setRedirectUri($g['redirect_uri']);

    $client->addScope('email');
    $client->addScope('profile');
    $client->setPrompt('select_account');

    return $client;
  }

  public function redirectToGoogle(): void {
    Session::start();
    $client = $this->googleClient();
    header("Location: " . $client->createAuthUrl());
    exit;
  }

  public function handleCallback(): void {
    Session::start();

    if (!isset($_GET['code'])) {
      Session::flash('error', 'Google sign-in cancelled or failed.');
      $this->redirect('/?r=login');
    }

    $client = $this->googleClient();
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (isset($token['error'])) {
      Session::flash('error', 'Google login error: ' . $token['error']);
      $this->redirect('/?r=login');
    }

    $client->setAccessToken($token);

    // Verify identity
    $payload = $client->verifyIdToken();
    if (!$payload) {
      Session::flash('error', 'Failed to verify Google ID token.');
      $this->redirect('/?r=login');
    }

    $email = $payload['email'] ?? '';
    $name  = $payload['name'] ?? 'Google User';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      Session::flash('error', 'Google email not available.');
      $this->redirect('/?r=login');
    }

    // Find or create local user
    $userModel = new User();
    $user = $userModel->findByEmail($email);

    if (!$user) {
      // Create user as verified (Google already owns the email)
      $randomPass = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
      $newId = $userModel->create($name, $email, $randomPass);
      $userModel->markVerified($newId);
      $user = $userModel->findById($newId);
    } else {
      // Optional: auto-verify existing account if needed
      if ((int)$user['is_verified'] !== 1) {
        $userModel->markVerified((int)$user['id']);
        $user = $userModel->findById((int)$user['id']);
      }
    }

    // ✅ After Google login → do OTP (required by your project)
    $this->startOtpFlow((int)$user['id'], $user['email'], $user['fullname']);
  }

  private function startOtpFlow(int $userId, string $email, string $fullname): void {
    $otp = (string)random_int(100000, 999999);
    $expiresAt = date('Y-m-d H:i:s', time() + 5 * 60);

    (new OtpCode())->upsert($userId, $otp, $expiresAt);

    try {
      $cfg = require __DIR__ . '/../../config/mail.php';

      $mail = new PHPMailer(true);
      $mail->isSMTP();
      $mail->Host = $cfg['smtp_host'];
      $mail->SMTPAuth = true;
      $mail->Username = $cfg['smtp_user'];
      $mail->Password = $cfg['smtp_pass'];
      $mail->SMTPSecure = $cfg['smtp_secure'];
      $mail->Port = $cfg['smtp_port'];

      $mail->setFrom($cfg['from_email'], $cfg['from_name']);
      $mail->addAddress($email, $fullname);
      $mail->isHTML(true);

      $mail->Subject = "Your OTP Code";
      $mail->Body = "Your OTP is: <b>{$otp}</b> (expires in 5 minutes).";
      $mail->send();
    } catch (Exception $e) {
      Session::flash('error', 'Failed to send OTP email.');
      $this->redirect('/?r=login');
    }

    Session::set('otp_user_id', $userId);
    $this->redirect('/?r=otp');
  }
}