<?php
defined('BASEPATH') or exit('No direct script access allowed');

class HomeController extends MY_Controller
{

  public function index()
  {
    $data = [
      'title' => 'blank page',
    ];
    $this->viewRender('/pages/blank/page_blank', $data);
  }
}
