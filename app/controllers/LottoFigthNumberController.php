<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class LottoFigthNumberController extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'lotto_figth_number';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $resultSqlArr = $this->handleQuery($request);
    $data = [
      'title' => 'กำหนดตั้งรับตามประเภท',
      'lottoConfig' => $resultSqlArr['lotto_config']
    ];
    $this->viewRender('/pages/figth_number/page_figthnumber', $data);
  }

  public function handleQuery($condition)
  {
    $userId = $_SESSION['users']['user_id'];
    $resLottoConfig = LottoRewardConfig::select('tb_lotto_reward_config.*', DB::raw("
        tb_lotto_type.lotto_name,
        tb_lotto_group.group_name,
        tb_lotto_reward_type.reward_name,
        tb_lotto_reward_type.description
        "))
      ->join('tb_lotto_type', 'tb_lotto_reward_config.lotto_type', '=', 'tb_lotto_type.id')
      ->join('tb_lotto_reward_type', 'tb_lotto_reward_config.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
      ->join('tb_lotto_group', 'tb_lotto_type.lotto_group_id', '=', 'tb_lotto_group.lotto_group_id')

      ->where('user_id', $userId)
      ->groupBy('lotto_reward_type', 'lotto_type')
      ->get();
    $resLottoConfigArr = [];
    foreach ($resLottoConfig as $key => $value) {
      $resLottoConfigArr[$value->lotto_type][] = $value;
    }
    $response = [
      'lotto_config' => $resLottoConfigArr,
    ];
    return $response;
  }

  public function updateOrCreate()
  {
    // try {
    extract($this->input->post());
    if ($reward_type && $lotto_type && $lotto_date && $fight_number && $fight_amount) {
      $userId = $this->session->userdata('users')['user_id'];
      $result =  DB::insert('insert into tb_figth_number (user_id, lotto_type_id,reward_type_id,lotto_date,figth_number,fight_amount,create_user,sts) values (?,?,?,?,?,?,?,?)', [$userId, $lotto_type, $reward_type, $lotto_date, $fight_number, $fight_amount, $userId, 1]);
      if ($result) {
        $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'เพิ่มข้อมูลสำเร็จ']);
      } else {
        $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'เพิ่มข้อมูลไม่สำเร็จ']);
      }
    } else {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }
    $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    // } catch (\Throwable $th) {
    //     dd(2);
    //     //throw $th;
    //     $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    // }
    $datess = explode("-", $lotto_date);
    $date = $datess[2] . '%2F' . $datess[1] . '%2F' . $datess[0];
    return redirect($this->routeUrl . '?statusLottoType=' . $lotto_type . '&dateResult=' . $date);
  }


  public function destory()
  {
    extract($this->input->post());
    $deleted = DB::delete('update tb_figth_number set sts = ? where id=?', [0, $id]);
    if ($deleted) {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    } else {
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'ลบข้อมูลไม่สำเร็จ']);
    }
    $datess = explode("-", $lotto_date);
    $date = $datess[2] . '%2F' . $datess[1] . '%2F' . $datess[0];
    return redirect($this->routeUrl . '?statusLottoType=' . $lotto_type . '&dateResult=' . $date);
  }

  public function apiUpdateFigthNumber()
  {

    try {
      extract($this->input->post());
      $userId = $this->session->userdata('users')['user_id'];
      foreach ($dataSave as $key => $val) {
        $find = LottoRewardConfig::where('lotto_type', $val['lotto_type'])
          ->where('lotto_reward_type', $val['lotto_reward_type'])
          ->where('user_id', $userId)
          ->update(['figth_max' => $val['figth_max']]);
      }
      echo json_encode(['status' => 'success']);
    } catch (\Throwable $th) {
      //throw $th;
      echo json_encode(['status' => 'faild']);
    }
  }
}
