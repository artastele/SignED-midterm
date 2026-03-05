<?php

class Controller {

  protected function redirect(string $path): void {
    $base = '/midterm';

    if (str_starts_with($path, '/')) {
      header("Location: {$base}{$path}");
    } else {
      header("Location: {$base}/{$path}");
    }
    exit;
  }

  // ✅ Add this so $this->view('login') works
  protected function view(string $name, array $data = []): void {
    // Make $data keys available as variables in the view
    extract($data, EXTR_SKIP);

    $base = __DIR__ . '/../app/views/';

    $header = $base . 'templates/header.php';
    $footer = $base . 'templates/footer.php';
    $file   = $base . $name . '.php';

    if (file_exists($header)) require $header;
    if (!file_exists($file)) {
      http_response_code(500);
      echo "View not found: " . htmlspecialchars($name);
      return;
    }
    require $file;
    if (file_exists($footer)) require $footer;
  }
}