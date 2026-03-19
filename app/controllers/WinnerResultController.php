<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class WinnerResultController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'winner_result';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination($this->routeUrl, $resultSqlArr['totalRows']);
    $data = [
      'title' => 'รายการถูกรางวัล',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'dataTableList' => $resultSqlArr['resultList'],
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/winner_result/page_winnerresult', $data);
  }

  public function handleSearch($request)
  {
    extract($request);
    if (!isset($flag)) {
      $flag = 'all';
    }
    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusLottoType' => empty($statusLottoType) ? 1 : $statusLottoType,
      'startDate' => empty($startDate) ? date("d/m/Y") : $startDate,
      'flag' => strval($flag) != 'all' ? $flag : 'all',
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  private function genBaseQueryLottoNumberDetail()
  {
    $userId = $_SESSION['users']['user_id'];
    $sqlWinnerAmount = "SUM(IF(tb_lotto_number_dtl.winner_flg = 1,tb_lotto_number_dtl.winner_amount,0))";
    return LottoNumberDetail::select(DB::raw("
        tb_lotto_number_dtl.user_id,
        tb_lotto_number_dtl.lotto_reward_type,
        tb_lotto_number_dtl.winner_flg,
        tb_lotto_number_dtl.flag,
        tb_lotto_number_dtl.numbers,
        tb_lotto_number_dtl.order_id,
        tb_lotto_number_dtl.lotto_type,
        tb_lotto_number_dtl.lotto_date,
        SUM(tb_lotto_number_dtl.reward) as reward,
        SUM(tb_lotto_number_dtl.amount) as amount,
        SUM(tb_lotto_number_dtl.received) as received,
        SUM(tb_lotto_number_dtl.received)+SUM(tb_lotto_number_dtl.comm) as received_total,
        SUM(tb_lotto_number_dtl.comm) as comm,
        $sqlWinnerAmount as winner_amount,
        SUM(tb_lotto_number_dtl.received)+SUM(tb_lotto_number_dtl.comm)+$sqlWinnerAmount as profit_lose
        "))
      ->where('tb_lotto_number_dtl.user_id', $userId)
      ->with(['lottoType', 'user', 'lottoReward']);
  }

  public function handleQuery($condition)
  {
    extract($condition);

    $result = $this->genBaseQueryLottoNumberDetail();
    $resultList = $this->genBaseQueryLottoNumberDetail();

    if (strval($flag)  != 'all') {

      $result = $result->where('tb_lotto_number_dtl.winner_flg', $flag);
      $resultList = $resultList->where('tb_lotto_number_dtl.winner_flg', $flag);
    }

    if (!empty($statusLottoType)) {
      $result = $result->where('tb_lotto_number_dtl.lotto_type', $statusLottoType);
      $resultList = $resultList->where('tb_lotto_number_dtl.lotto_type', $statusLottoType);
    }

    if (!empty($startDate)) {
      $lottoDate = convertDateTHSqlNoTime($startDate);
      $result = $result->where('tb_lotto_number_dtl.lotto_date', $lottoDate);
      $resultList = $resultList->where('tb_lotto_number_dtl.lotto_date', $lottoDate);
    }

    $resultList = $resultList->groupBy('tb_lotto_number_dtl.lotto_reward_type');
    $totalRows = $result->count();
    $resultRows = $result->offset($perPage - 1)->limit(10)->get();

    $response = [
      'totalRows' => $totalRows,
      'resultRows' => $resultRows,
      'resultList' => $resultList->get()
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
}
