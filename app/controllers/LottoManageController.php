<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class LottoManageController extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $resultSqlArr = $this->handleQuery();
    // $this->handlePagination('lotto_category',$resultSqlArr['totalRows']);

    $data = [
      'title' => 'ข้อมูลผู้ใช้ระบบ',
      'data' => $resultSqlArr['resultData'],
    ];
    $this->viewRender('/pages/lotto_category/page_lottocategory', $data);
  }

  public function handleQuery()
  {
    $result = DB::select('SELECT * FROM tb_lotto_type');
    $result_reward_group = $this->getRewradGroup($result);
    $response = [
      'resultData' => (empty($result_reward_group)) ? $result : $result_reward_group
    ];
    return $response;
  }

  private function getRewradGroup($data = null)
  {
    if (empty($data)) {
      return null;
    }
    $res = [];
    foreach ($data as $row) {

      $result_reward_group = DB::select("SELECT * FROM tb_lotto_reward_type WHERE reward_group_id = {$row->reward_group_id}");
      $row->items = $result_reward_group;
      $res[] = $row;
    }
    return $res;
  }

  public function updateOrCreate()
  {
    // try {
    extract($this->input->post());
    $findLotGroup = LottoGroup::find($statusLottoGroup);
    $rewardGroup = $findLotGroup->reward_group_id;

    if ($id == 0) {
      try {
        $userId = $this->session->userdata('users')['user_id'];
        $result =  DB::insert('insert into tb_lotto_type (lotto_group_id,reward_group_id, lotto_name,lotto_period,lotto_date_open,reward_time,time_close,date_created,admin_id,sts) values (?,?,?,?,?,?,?,?,?,?)', [$statusLottoGroup, $rewardGroup, $lotto_name, $lotto_period, $lotto_date_open, $reward_time, $time_close, date("Y-m-d h:i:s"), $userId, 1]);
        $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'เพิ่มข้อมูลสำเร็จ']);
      } catch (\Throwable $th) {
        //throw $th;
        $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'เพิ่มข้อมูลไม่สำเร็จ']);
      }
    } else {

      try {
        $result  = DB::update(
          'update tb_lotto_type set lotto_name = ?, lotto_period = ? , lotto_date_open = ?, reward_time = ?, time_close = ?, lotto_group_id= ?, reward_group_id = ? where id = ?',
          [$lotto_name, $lotto_period, $lotto_date_open, $reward_time, $time_close, $statusLottoGroup, $rewardGroup, $id]
        );
        $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'แก้ไขข้อมูลสำเร็จ']);
      } catch (\Throwable $th) {
        //throw $th;
        dd($th);
        $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'แก้ไขข้อมูลไม่สำเร็จ']);
      }
    }
    return redirect('lotto_category');
  }

  public function create()
  {
  }

  public function edit($id)
  {
  }

  public function destory()
  {
    extract($this->input->post());
    $deleted = DB::delete('delete from tb_lotto_type where id=?', [$id]);
    if ($deleted) {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    } else {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'ลบข้อมูลไม่สำเร็จ']);
    }
    return redirect('lotto_category');
  }
  public function suspend()
  {
    extract($this->input->post());
    $txt = $data_value == 1 ? 'ยกเลิกระงับ' : 'ระงับ';
    $deleted = DB::delete('update tb_lotto_type set sts = ? where id=?', [$data_value, $id]);
    if ($deleted) {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => $txt . 'ข้อมูลสำเร็จ']);
    } else {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => $txt . 'ข้อมูลไม่สำเร็จ']);
    }
    return redirect('lotto_category');
  }

  public function apiCheckUsername()
  {
    extract($this->input->post());
    $count = Users::where('username', $username)
      ->whereNotIn('id', [$userId])
      ->count();
    $response = ['duplicate' => ($count > 0)];
    echo json_encode($response);
  }

  public function getRewardGroup()
  {
    $result = DB::select('SELECT reward_group_id FROM tb_lotto_reward_type GROUP BY reward_group_id');
    $response = ['data' => $result];
    echo json_encode($response);
  }
}
