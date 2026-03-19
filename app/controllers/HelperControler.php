<?php
defined('BASEPATH') or exit('No direct script access allowed');

class HelperController extends CI_Controller
{

  public function listAgency()
  {
    $resultUser = Users::all();
    return $resultUser;
  }
}
