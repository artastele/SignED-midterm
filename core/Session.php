<?php
class Session {
  public static function start(): void {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
  }

  public static function set(string $key, $value): void { $_SESSION[$key] = $value; }
  public static function get(string $key, $default=null) { return $_SESSION[$key] ?? $default; }
  public static function forget(string $key): void { unset($_SESSION[$key]); }

  public static function flash(string $key, $value=null) {
    if ($value === null) {
      $v = $_SESSION['_flash'][$key] ?? null;
      unset($_SESSION['_flash'][$key]);
      return $v;
    }
    $_SESSION['_flash'][$key] = $value;
  }

  public static function destroy(): void {
    session_destroy();
  }
}