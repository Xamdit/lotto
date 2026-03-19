<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class LottoAwardCalculateController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'lotto_award_calculate';
    $this->load->library('calculratelottoall');
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearchLottoCalculate($request);
    $resultSqlArr = $this->handleQuery($searchCondition, $request);

    $this->handlePagination($this->routeUrl, $resultSqlArr['totalRows'], 20);
    $data = [
      'title' => 'ประมวลผลออกรางวัล',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/lotto_calculate/page_lottocalculate', $data);
  }

  public function create()
  {
    extract($this->input->get());

    $result = empty($lotto_type) ? new stdClass()  : LottoType::find($lotto_type);
    $data = [
      'mode' => 'create',
      'id' => 0,
      'title' => 'ประมวลผลออกรางวัล',
      'data' => $result
    ];
    $this->viewRender('/pages/lotto_calculate/form_lottocalculate', $data);
  }

  public function handleQuery($condition, $request)
  {
    extract($condition);
    $result = LottoType::select('*')->Active();
    if ($searchRewradType != 1) {
      if ($statusLottoType != 'all') {
        $result = $result->where('id', $statusLottoType);
      }
      // if($lottoDate){
      //     $result = $result->where('lotto_date', $lottoDate);
      // }
    }

    $result = $result->where('auto_result', '' . $searchRewradType);
    $totalRows = $result->count();
    $resultRows = $result->offset($perPage - 1)
      ->limit(20)
      ->orderBy('lotto_date')
      ->orderBy('time_close')
      ->get();
    $response = [
      'totalRows' => $totalRows,
      'resultRows' => $resultRows
    ];
    return $response;
  }

  public function updateOrCreate()
  {
    try {
      extract($this->input->post());

      $userId = $this->session->userdata('users')['user_id'];
      // $data['time'] = $data['time'];
      $data['result_date'] = convertDateTHSqlNoTime($data['result_date']);
      $data['date_time_closed'] = convertDatePicker($data['date_time_closed']);
      $data['flag'] = 1;
      if ($mode == 'create') {
        $data['date_time_add'] =  date('Y-m-d H:i:s');
        $data['user_add'] = $userId;
      } else {
        $data['date_time_update'] =  date('Y-m-d H:i:s');
        $data['user_update'] = $userId;
      }

      LottoResult::updateOrCreate(
        ['id' => $id],
        $data
      );

      $resLottoType = LottoType::find($data['lotto_type']);
      $resLottoType->lotto_date = date('Y-m-d', strtotime("+$resLottoType->lotto_period day", strtotime($resLottoType->lotto_date)));
      $resLottoType->lotto_date_open = date('Y-m-d 00:00:01');
      $resLottoType->save();
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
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

  public function apiCalculateLottoRisk()
  {
    $response = $this->calculratelottoall->calculateLottoRisk($this->input->post());
    echo json_encode($response);
  }

  public function apiCalculateLottoRisk2()
  {
    $response = $this->calculratelottoall->calculateLottoRisk3($this->input->post());
    echo json_encode($response);
  }
}
