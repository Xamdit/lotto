<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PartnerStoreController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'partner_store';
  }

  public function index()
  {
    $userId = $_SESSION['users']['user_id'];
    $selectUserChild = getUserByParentId($userId);
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch01($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination($this->routeUrl, $resultSqlArr['totalRows']);
    $data = [
      'title' => 'แบ่งหุ้น/เก็บของ',
      'selectUserChild' => $selectUserChild,
      'userParentId' => $userId,
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/partner_store/page_partnerstore', $data);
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
      extract($this->input->post());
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

  public function apiPartnerStore()
  {
    extract($this->input->post());

    $resLottoConfig = LottoRewardConfig::where('user_id', $userId)
      ->with('lottoType')
      ->groupBy('lotto_type')
      ->get();

    $resLottoConfigParent = LottoRewardConfig::where('user_id', $userParentId)
      ->with('lottoType')
      ->groupBy('lotto_type')
      ->get();
    $response['user'] = $resLottoConfig->toArray();
    $response['user_parent'] = $resLottoConfigParent->toArray();
    echo json_encode($response);
  }

  public function apiPartnerStoreUpdate()
  {
    extract($this->input->post());
    try {
      foreach ($dataUpdate as $key => $value) {
        LottoRewardConfig::where('user_id', $userId)
          ->where('lotto_type', $value['lotto_type'])
          ->update($value);
      }

      echo json_encode(['status' => 'success']);
    } catch (\Throwable $th) {

      echo json_encode(['status' => 'faild']);
    }
  }
}
