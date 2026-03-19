<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class LottoFigthNumberControllerCategory extends MY_Controller
{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'figth_number_category';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $resultSqlArr = $this->handleQuery($request);
    $data = [
      'title' => 'กำหนดตั้งรับตามเลข',
      'date' => $resultSqlArr['date'],
      'dategen'  => $resultSqlArr['dategen'],
      'name' => $resultSqlArr['name'],
      'group' => $resultSqlArr['group'],
      'data' =>   $resultSqlArr['data'],
      'lotto_type' => $resultSqlArr['lotto_type'],
      'count' => $resultSqlArr['count']
    ];
    $this->viewRender('/pages/figth_number/page_figthnumber_category', $data);
  }

  public function handleQuery($condition)
  {


    $lotto_name = '';
    $result_reward_group = [];
    $data = [];
    $statusLottoType = '';
    $dateResult = date('d/m/Y');
    $date = '';
    $count = 0;
    if (count($condition) > 0) {
      extract($condition);
      $date_split = explode("/", $dateResult);
      $date = $date_split[2] . "-" . $date_split[1] . "-" . $date_split[0];
      $result = DB::select('SELECT * FROM tb_lotto_type WHERE id = ?', [$statusLottoType]);
      $lotto_name = $result[0]->lotto_name;
      $reward_type =  $result[0]->reward_group_id;
      $userid = $_SESSION['users']['user_id'];

      $result_reward_group = DB::select('SELECT * FROM tb_lotto_reward_type WHERE reward_group_id = ?', [$reward_type]);

      $data = DB::select('SELECT
            tb_lotto_type.lotto_name,
            tb_lotto_type.reward_group_id,
            tb_lotto_reward_type.description,
            tb_figth_number.id,
            tb_figth_number.lotto_date,
            tb_figth_number.reward_type_id,
            tb_figth_number.figth_number,
            tb_figth_number.fight_amount
            FROM
            tb_lotto_type
            INNER JOIN tb_lotto_reward_type ON tb_lotto_type.reward_group_id =
            tb_lotto_reward_type.reward_group_id
            INNER JOIN tb_figth_number ON tb_lotto_type.id = tb_figth_number.lotto_type_id
            AND tb_lotto_reward_type.id = tb_figth_number.reward_type_id
            WHERE
            tb_lotto_type.id = ? AND tb_figth_number.user_id = ? AND tb_figth_number.lotto_date = ? AND tb_figth_number.sts = ?', [$statusLottoType, $userid, $date, 1]);

      $count =  DB::select('SELECT
            tb_lotto_type.lotto_name,
            COUNT(tb_figth_number.reward_type_id) AS count,
            tb_lotto_type.reward_group_id,
            tb_lotto_reward_type.description,
            tb_figth_number.lotto_date,
            tb_figth_number.reward_type_id,
            tb_figth_number.figth_number,
            tb_figth_number.fight_amount
            FROM
            tb_lotto_type
            INNER JOIN tb_lotto_reward_type ON tb_lotto_type.reward_group_id =
            tb_lotto_reward_type.reward_group_id
            INNER JOIN tb_figth_number ON tb_lotto_type.id = tb_figth_number.lotto_type_id
            AND tb_lotto_reward_type.id = tb_figth_number.reward_type_id
            WHERE
            tb_lotto_type.id = ? AND tb_figth_number.user_id = ? AND tb_figth_number.sts = ?
            GROUP BY tb_figth_number.reward_type_id
            ORDER BY  count DESC', [$statusLottoType, $userid, $date, 1]);
      $count = $count ? $count[0]->count : 0;
    }
    $response = [
      'name' => $lotto_name,
      'group' => $result_reward_group,
      'data' =>   $data,
      'lotto_type' => $statusLottoType,
      'date' => $dateResult,
      'dategen' =>  $date,
      'count' => $count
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
}
