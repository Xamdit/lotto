<?php
defined('BASEPATH') or exit('No direct script access allowed');

class NumberPredictController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'คาดคะเนยอด';
    $this->load->library('calculratelottoall');
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch01($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination($this->routeUrl, $resultSqlArr['totalRows']);
    $data = [
      'title' => 'คาดคะเนยอด',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/number_predict/page_number_predict', $data);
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

  public function apiNumberPredict()
  {
    $response = $this->calculratelottoall->calNumberpredict3($this->input->post());
    echo json_encode($response);
  }
}
