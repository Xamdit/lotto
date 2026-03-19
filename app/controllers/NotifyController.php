<?php
defined('BASEPATH') or exit('No direct script access allowed');

class NotifyController extends MY_Controller
{

  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'notify';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch06($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination($this->routeUrl, $resultSqlArr['totalRows']);

    $data = [
      'title' => 'ข้อมูลแจ้งเตือน',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/notify/page_notify', $data);
  }

  public function handleQuery($condition)
  {
    $userId = $this->session->userdata('users')['user_id'];
    extract($condition);
    $result = NotifyUsers::select('*')->where('user_id', $userId)->orderBy('sts', 'desc')->orderBy('created_at', 'desc');
    if (!empty($keyword)) {
      $result = $result->orWhere('notify_detail', 'like', "$keyword%");
    }

    if ($status != 0) {
      $result = $result->where('sts', $status);
    }

    if (!empty($startDateSql) && !empty($endDateSql)) {
      $result = $result->whereBetween('created_at', [$startDateSql, $endDateSql]);
    }

    if ($statusHistory != 0) {
      $result = $result->where('action_id', $statusHistory);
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
      $dataArr = explode(',', $data);
      NotifyUsers::whereIn('id', $dataArr)->update(['sts' => 1]);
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
    NotifyUsers::find($id)->delete();
    $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    return redirect($this->routeUrl);
  }
}
