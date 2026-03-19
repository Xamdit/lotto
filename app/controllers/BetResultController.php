<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . "/controllers/DashbroadController.php");
class BetResultController extends DashbroadController
{
  public function __construct()
  {
    parent::__construct();
    $this->title = 'รอผลเดิมพัน';
    $this->objDB = new ViewNumberCurrent;
    $this->urlApiGetBalance = 'api/getbalance-betresult';
  }
}
