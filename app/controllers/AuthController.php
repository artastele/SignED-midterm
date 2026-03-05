<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class AuthController extends Controller {

  private function mailer(): PHPMailer {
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
    $mail->isHTML(true);
    return $mail;
  }

  // ✅ Normalize name: remove extra spaces + Title Case
  private function normalizeName(string $name): string {
    $name = trim($name);
    $name = preg_replace('/\s+/', ' ', $name); // collapse spaces
    $name = mb_strtolower($name, 'UTF-8');
    $name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
    return $name;
  }

  public function showRegister(): void { $this->view('register'); }

  public function register(): void {
    Session::start();
    if (!Csrf::verify($_POST['_csrf'] ?? null)) {
      Session::flash('error', 'Invalid request (CSRF).');
      $this->redirect('/?r=register');
    }

    // ✅ expanded form fields
    $first  = trim($_POST['first_name'] ?? '');
    $middle = trim($_POST['middle_name'] ?? '');
    $last   = trim($_POST['last_name'] ?? '');

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($first === '' || $last === '' || $email === '' || $password === '' || $confirm === '') {
      Session::flash('error', 'Please fill in all required fields.');
      $this->redirect('/?r=register');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      Session::flash('error', 'Invalid email format.');
      $this->redirect('/?r=register');
    }

    if (strlen($password) < 6) {
      Session::flash('error', 'Password must be at least 6 characters.');
      $this->redirect('/?r=register');
    }

    if ($password !== $confirm) {
      Session::flash('error', 'Passwords do not match.');
      $this->redirect('/?r=register');
    }

    // ✅ build + normalize fullname
    $fullname = $first . ($middle !== '' ? ' ' . $middle : '') . ' ' . $last;
    $fullname = $this->normalizeName($fullname);

    $userModel = new User();
    if ($userModel->findByEmail($email)) {
      Session::flash('error', 'Email is already registered.');
      $this->redirect('/?r=register');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $userId = $userModel->create($fullname, $email, $hash);

    $token = bin2hex(random_bytes(32));
    (new EmailVerification())->create($userId, $token);

    // ✅ include /midterm + query routes in verification link
    $verifyLink = $this->baseUrl() . "/?r=verify-email&token=" . urlencode($token);

    try {
      $mail = $this->mailer();
      $mail->addAddress($email, $fullname);
      $mail->Subject = "Verify your email";
      $mail->Body = "Click to verify your account: <a href='{$verifyLink}'>Verify Email</a>";
      $mail->send();
    } catch (Exception $e) {
      Session::flash('error', 'Registered, but failed to send verification email.');
      $this->redirect('/?r=login');
    }
  }

  public function showVerifyEmail(): void {
    $this->view('verify_email');
  }

  public function verifyEmail(): void {
    Session::start();
    $token = trim($_GET['token'] ?? '');
    if ($token === '') {
      Session::flash('error', 'Invalid verification token.');
      $this->redirect('/?r=login');
    }

    $verModel = new EmailVerification();
    $row = $verModel->findByToken($token);
    if (!$row) {
      Session::flash('error', 'Token not found or already used.');
      $this->redirect('/?r=login');
    }

    $userId = (int)$row['user_id'];
    (new User())->markVerified($userId);
    // $verModel->deleteByUserId($userId);  // keep record

    Session::flash('success', 'Email verified! You can now log in.');
    $this->redirect('/?r=login');
  }

  public function showLogin(): void { $this->view('login'); }

  public function login(): void {
    Session::start();
    if (!Csrf::verify($_POST['_csrf'] ?? null)) {
      Session::flash('error', 'Invalid request (CSRF).');
      $this->redirect('/?r=login');
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
      Session::flash('error', 'Email and password are required.');
      $this->redirect('/?r=login');
    }

    $userModel = new User();
    $user = $userModel->findByEmail($email);

    // ✅ clearer: must be registered first to receive OTP
    if (!$user) {
      Session::flash('error', 'Account not found. Please register first.');
      $this->redirect('/?r=login');
    }

    if (!password_verify($password, $user['password'])) {
      Session::flash('error', 'Incorrect email or password.');
      $this->redirect('/?r=login');
    }

    if ((int)$user['is_verified'] !== 1) {
      Session::flash('error', 'Please verify your email before logging in.');
      $this->redirect('/?r=login');
    }

    // ✅ OTP only after correct login + verified
    $otp = (string)random_int(100000, 999999);
    $expiresAt = date('Y-m-d H:i:s', time() + 5 * 60);

    (new OtpCode())->upsert((int)$user['id'], $otp, $expiresAt);

    try {
      $mail = $this->mailer();
      $mail->addAddress($user['email'], $user['fullname']);
      $mail->Subject = "Your OTP Code";
      $mail->Body = "Your OTP is: <b>{$otp}</b> (expires in 5 minutes).";
      $mail->send();
    } catch (Exception $e) {
      Session::flash('error', 'Failed to send OTP email.');
      $this->redirect('/?r=login');
    }

    Session::set('otp_user_id', (int)$user['id']);
    $this->redirect('/?r=otp');
  }

  public function showOtp(): void { $this->view('otp'); }

  public function verifyOtp(): void {
    Session::start();
    if (!Csrf::verify($_POST['_csrf'] ?? null)) {
      Session::flash('error', 'Invalid request (CSRF).');
      $this->redirect('/?r=otp');
    }

    $userId = (int)Session::get('otp_user_id', 0);
    $otp = trim($_POST['otp'] ?? '');

    if ($userId <= 0) {
      Session::flash('error', 'OTP session expired. Please log in again.');
      $this->redirect('/?r=login');
    }

    if (!preg_match('/^\d{6}$/', $otp)) {
      Session::flash('error', 'OTP must be 6 digits.');
      $this->redirect('/?r=otp');
    }

    $otpModel = new OtpCode();
    if (!$otpModel->validate($userId, $otp)) {
      Session::flash('error', 'Invalid or expired OTP.');
      $this->redirect('/?r=otp');
    }

    // $otpModel->deleteByUserId($userId); // <-- remove this

  $user = (new User())->findById($userId);

Session::set('user_id', $userId);
Session::set('user_name', $user ? $user['fullname'] : 'Learner');

$this->redirect('/?r=home');
  }

  public function logout(): void {
    Session::start();
    Session::destroy();
    $this->redirect('/?r=login');
  }

  private function baseUrl(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $basePath = '/midterm'; // ✅ important
    return "{$scheme}://{$host}{$basePath}";
  }
}