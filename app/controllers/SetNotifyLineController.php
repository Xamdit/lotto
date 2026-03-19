<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SetNotifyLineController extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
  }

  public function index()
  {
    $dataContent = $this->handleQuery();
    $data = [
      'title' => 'กำหนดค่าการแจ้งเตือน Line',
      'data' => $dataContent,
    ];

    $this->viewRender('/pages/notifyline/page_setnotifyline', $data);
  }

  public function handleQuery()
  {
    $result = LineSetting::active()->get();
    return $result;
  }

  public function updateOrCreate()
  {
    extract($this->input->post());
    try {

      $userId = $this->session->userdata('users')['user_id'];

      foreach ($data as $key => $value) {
        $id = $value['line_id'];
        unset($value['line_id']);
        if (empty($id)) {
          $value['created_by'] = $userId;
        } else {
          $value['updated_by'] = $userId;
        }
        LineSetting::updateOrCreate(['id' => $id], $value);
      }

      foreach ($dataDelete as $key => $value) {
        if (!empty($value)) {
          LineSetting::where('id', $value)->update(['status' => 0, 'updated_by' => $userId]);
        }
      }
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
      //throw $th;
      dd($th);
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }

    return redirect('setnotify_line');
  }
}
