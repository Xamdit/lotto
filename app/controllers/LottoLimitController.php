<?php

use Illuminate\Support\Facades\Response;

defined('BASEPATH') or exit('No direct script access allowed');

class LottoLimitController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'lotto_limit';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch03($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination($this->routeUrl, $resultSqlArr['totalRows']);
    $data = [
      'title' => 'รายการเลขอั้น',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/lotto_limit/page_lotto_limit', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);

    $result = LottoDeprive::select('*');
    if (!empty($keyword)) {
      $result = $result->orWhere('number', 'like', "$keyword%")
        ->orWhere('lotto_date', 'like', "$keyword%");
    }

    if ($statusLottoType) {
      $result = $result->where('lotto_type', $statusLottoType);
    }

    if ($lottoDate) {
      $result = $result->where('lotto_date', $lottoDate);
    }

    $totalRows = $result->count();
    $resultRows = $result->offset($perPage - 1)->limit(10)->get();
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

      LottoDeprive::updateOrCreate(
        ['id' => $id],
        $data
      );
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
      //throw $th;
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }
    return redirect($this->routeUrl);
  }


  public function destory()
  {
    try {
      extract($this->input->post());
      LottoDeprive::find($id)->delete();
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
      //throw $th;
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'ลบข้อมูลไม่สำเร็จ']);
    }
    return redirect($this->routeUrl);
  }

  public function getLottoDate()
  {
    extract($this->input->post());
    $result = LottoDate::where('lotto_type', $lottoType)->Active()->get();
    echo $result->toJson();
  }
}
