<?php
class Csrf {
  public static function token(): string {
    Session::start();
    if (!Session::get('_csrf')) {
      Session::set('_csrf', bin2hex(random_bytes(16)));
    }
    return Session::get('_csrf');
  }

  public static function verify(?string $token): bool {
    Session::start();
    return $token && hash_equals(Session::get('_csrf', ''), $token);
  }
}