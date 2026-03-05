<?php

class HomeController extends Controller {

  public function index(): void {

    Session::start();

    $userId = Session::get('user_id');

    if (!$userId) {
      $this->redirect('/?r=login');
    }

    $user = (new User())->findById($userId);

    $this->view('home', [
      'user' => $user
    ]);
  }
}