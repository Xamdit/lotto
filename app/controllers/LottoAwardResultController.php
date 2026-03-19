<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class LottoAwardResultController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    if (php_sapi_name() != 'cli') {
      $decodedArray = $this->handleDecodeJWT();
      $rendomUsername = isset($decodedArray['name']) ? $decodedArray['name'] : null;
      $count = 0;
      if ($rendomUsername) {
        $count = Users::where('username', $rendomUsername)->count();
      }
      if ($count == 0) {
        $this->authLogin();
      }
    }
    $this->routeUrl = 'lotto_award_result';
    $this->load->library('calculratelottoall');
  }

  public function index()
  {
    if ($this->input->get()) {
      extract($this->input->get());
      $date_split = explode("/", $dateResult);
      $date = $date_split[2] . "-" . $date_split[1] . "-" . $date_split[0];
      $results = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 GROUP BY lotto_type');
      $results1 = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 AND result_date = ? ORDER BY lotto_type,result_date ASC', [$date]);
    } else {
      $date = date('Y-m-d');
      $results = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 GROUP BY lotto_type');
      $results1 = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 AND result_date = ? ORDER BY lotto_type,result_date ASC', [$date]);
    }
    $result = DB::select('SELECT lotto_name FROM tb_lotto_type WHERE id = 1');
    $result1 = DB::select('SELECT *,tb_lotto_result.id FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type  WHERE lotto_type = 1 ORDER BY result_date ASC');


    //exit;

    $data = [
      'title' => 'ผลออกรางวัล',
      'lottoDataThai' => $result1,
      'lottoTypeThai' =>  $result[0]->lotto_name,
      'lottoData' => $results1,
      'lottoType' => $results,
      'date' => $date
    ];
    $this->viewRender('/pages/lotto_award_result/page_lotto_award_result', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);
    $lottoResult = LottoResult::select('*');

    if ($statusLottoType) {
      $lottoResult = $lottoResult->where('lotto_type', $statusLottoType);
    }
    if ($lottoDate) {
      $lottoResult = $lottoResult->where('result_date', $lottoDate);
    }

    $lottoResult = $lottoResult->first();
    if ($lottoResult) {
      $result = LottoNumber::where('lotto_type', $lottoResult->lotto_type)
        ->where('lotto_date', $lottoResult->result_date)
        ->where('winner_flg', 1);

      $totalRows = $result->count();
      $resultRows = $result->offset($perPage - 1)->limit(10)->get();
      $response = [
        'totalRows' => $totalRows,
        'lottoResult' => $lottoResult,
        'resultRows' => $resultRows
      ];
    } else {
      $response = [
        'totalRows' => 0,
        'lottoResult' => $lottoResult,
        'resultRows' => []
      ];
    }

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

  public function apiCheckLottoReward()
  {
    extract($this->input->post());
    $response = $this->calculratelottoall->checkLottoReward($this->input->post());
    echo json_encode($response);
  }

  public function apiSaveLottoReward()
  {
    extract($this->input->post());
    $resFind = LottoResult::find($lottoResultId);
    $resFind->flag = 0;
    $resFind->save();
    LottoNumber::where('lotto_type', $resFind->lotto_type)
      ->where('lotto_date', $resFind->result_date)
      ->update(['flag' => 2]);
    LottoNumberDetail::where('lotto_type', $resFind->lotto_type)
      ->where('lotto_date', $resFind->result_date)
      ->update(['flag' => 2]);
    $response = $this->calculratelottoall->saveLottoReward($this->input->post());
    echo json_encode($response);
  }

  public function apiSaveLottoRewardCLI()
  {
    $dateEnd = date('Y-m-d');
    $dateStart = date('Y-m-d', strtotime($dateEnd . "-3 days"));
    // $results = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 GROUP BY lotto_type');
    // $results1 = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 AND result_date = ? ORDER BY lotto_type,result_date ASC', [$date]);
    // $result = DB::select('SELECT lotto_name FROM tb_lotto_type WHERE id = 1');
    $result1 = DB::select('SELECT *,tb_lotto_result.id FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type  WHERE result_date BETWEEN ? AND  ? ORDER BY result_date ASC', [$dateStart, $dateEnd]);
    // $data = [
    // 	'title' => 'ผลออกรางวัล',
    // 	'lottoDataThai' => $result1,
    // 	'lottoTypeThai' =>  $result[0]->lotto_name,
    // 	'lottoData' => $results1,
    // 	'lottoType' => $results,
    // 	'date' => $date
    // ];
    foreach ($result1 as $key => $value) {
      if ($value->flag === 1) {
        $resFind = LottoResult::find($value->id);
        $response = $this->calculratelottoall->saveLottoRewardCli($value->id);
        if ($response->status) {
          $resFind->flag = 0;
          $resFind->save();
          LottoNumber::where('lotto_type', $resFind->lotto_type)
            ->where('lotto_date', $resFind->result_date)
            ->update(['flag' => 2]);
          LottoNumberDetail::where('lotto_type', $resFind->lotto_type)
            ->where('lotto_date', $resFind->result_date)
            ->update(['flag' => 2]);
          echo json_encode($response);
        }
      }
    }
  }

  public function apiSaveLottoRewardCLI2()
  {
    $dateEnd = date('Y-m-d');
    $dateStart = date('Y-m-d', strtotime($dateEnd . "-3 days"));
    // $results = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 GROUP BY lotto_type');
    // $results1 = DB::select('SELECT tb_lotto_result.*,tb_lotto_type.lotto_name FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type WHERE lotto_type != 1 AND result_date = ? ORDER BY lotto_type,result_date ASC', [$date]);
    // $result = DB::select('SELECT lotto_name FROM tb_lotto_type WHERE id = 1');
    $result1 = DB::select('SELECT *,tb_lotto_result.id FROM tb_lotto_result INNER JOIN tb_lotto_type ON tb_lotto_type.id = tb_lotto_result.lotto_type  WHERE result_date BETWEEN ? AND  ? ORDER BY result_date ASC', [$dateStart, $dateEnd]);
    // $data = [
    // 	'title' => 'ผลออกรางวัล',
    // 	'lottoDataThai' => $result1,
    // 	'lottoTypeThai' =>  $result[0]->lotto_name,
    // 	'lottoData' => $results1,
    // 	'lottoType' => $results,
    // 	'date' => $date
    // ];
    foreach ($result1 as $key => $value) {
      if ($value->flag === 1) {
        $resFind = LottoResult::find($value->id);
        $response = $this->calculratelottoall->saveLottoRewardCli2($value->id);
        if ($response->status) {
          $resFind->flag = 0;
          $resFind->save();
          LottoNumber::where('lotto_type', $resFind->lotto_type)
            ->where('lotto_date', $resFind->result_date)
            ->update(['flag' => 2]);
          LottoNumberDetail::where('lotto_type', $resFind->lotto_type)
            ->where('lotto_date', $resFind->result_date)
            ->update(['flag' => 2]);
          echo json_encode($response);
        }
      }
    }
  }
}
