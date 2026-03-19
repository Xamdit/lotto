<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DiscountSettingController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'discount_setting';
  }

  public function index()
  {

    $request = empty($this->input->get()) ? [] : $this->input->get();
    $selectUserChild = getUserByParentId($_SESSION['users']['user_id']);
    $userId = empty($request['userId']) ? $selectUserChild[0]->UserId->id : $request['userId'];
    $searchCondition = $this->handleSearch01($request);
    $resultSqlArr = $this->handleQuery($searchCondition);

    $dataDiscountSetting = $this->getDataDiscountSetting($userId);
    $data = [
      'title' => 'อัตราจ่าย/คอมมิชชั่น',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'dataDiscount' => $dataDiscountSetting,
      'selectUserChild' => $selectUserChild,
      'userId' => $userId
    ];
    $this->viewRender('/pages/discount_setting/page_discountsetting', $data);
  }

  public function handleQuery($condition)
  {
    $response = [
      'totalRows' => 0,
      'resultRows' => []
    ];
    return $response;
  }

  public function updateOrCreate()
  {
    try {
      $userId = $_SESSION['users']['user_id'];
      extract($this->input->post());
      $userId = $userIdSelect;
      $this->updateDiscountSetting($this->input->post(), $userId);
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
      //throw $th;
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }
    return redirect($this->routeUrl);
  }


  public function destory()
  {
    extract($this->input->post());
    $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    return redirect($this->routeUrl);
  }
}
