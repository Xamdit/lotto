<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class AwardPeriodController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'award_period';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch03_1($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $data = [
      'title' => 'งวดออกรางวัล',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
    ];
    $this->viewRender('/pages/award_period/page_award_period', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);
    $result = LottoDate::select('tb_lotto_date.*')
      ->join('tb_lotto_type', 'tb_lotto_date.lotto_type', '=', 'tb_lotto_type.id');
    if (!empty($keyword)) {
      $result = $result->Where('tb_lotto_type.lotto_name', 'like', "$keyword%");
    }
    if (!empty($statusLottoType)) {
      $result = $result->where('tb_lotto_date.lotto_type', $statusLottoType);
    }
    if (!empty($lottoDate)) {
      $result = $result->where('tb_lotto_date.date_closed', $lottoDate);
    }

    $totalRows = $result->count();
    $response = [
      'totalRows' => $totalRows,
      'resultRows' => $result->get()
    ];
    return $response;
  }

  public function updateOrCreate()
  {

    try {
      extract($this->input->post());
      $date_closed = convertDateTHSqlNoTime($date_closed);
      if ($id != -1) {

        $result  = DB::update(
          'update tb_lotto_date set date_closed = ?, lotto_type = ? where id = ?',
          [$date_closed, $statusLottoType, $id]
        );

        if ($result) {
          $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'แก้ไขข้อมูลสำเร็จ']);
        } else {
          $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'แก้ไขข้อมูลไม่สำเร็จ']);
        }
      } else {

        $result =  DB::insert('insert into tb_lotto_date (date_closed, lotto_type) values (?,?)', [$date_closed, $statusLottoType]);
        if ($result) {
          $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'เพิ่มข้อมูลสำเร็จ']);
        } else {
          $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'เพิ่มข้อมูลไม่สำเร็จ']);
        }
      }
    } catch (\Throwable $th) {
      //throw $th;
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }
    return redirect($this->routeUrl);
  }


  public function destory()
  {
    extract($this->input->post());
    $deleted = DB::delete('delete from tb_lotto_date where id=?', [$id]);
    if ($deleted) {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    } else {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'ลบข้อมูลไม่สำเร็จ']);
    }
    return redirect($this->routeUrl);
  }
}
