<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class AwardDiscountController extends MY_Controller

{
  private $routeUrl;
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->routeUrl = 'award_discount';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch09($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $data = [
      'title' => 'อัตราจ่าย/คอมมิชชั่น',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr
    ];

    $this->viewRender('/pages/reward_discount/page_reward_discount', $data);
  }

  public function handleQuery($condition)
  {

    extract($condition);
    if ($statusLottoType != 0) {
      $result1 = DB::select('SELECT
            tb_lotto_type.id AS lotto_type_id,
            tb_lotto_type.lotto_name AS lotto_name,
            tb_lotto_reward_type.description AS reward_name,
            tb_lotto_reward_type.reward_name AS name,
            tb_lotto_reward_type.id AS reward_type
           FROM
            tb_lotto_type
            INNER JOIN
            tb_lotto_reward_type
            ON
             tb_lotto_type.reward_group_id = tb_lotto_reward_type.reward_group_id
             WHERE tb_lotto_type.id =  :statusLottoType', ['statusLottoType' => $statusLottoType]);

      $result2 = DB::select('SELECT
            tb_lotto_type.lotto_name,
            tb_lotto_rate_set.rate_order AS rate_order,
            tb_lotto_rate_set.id AS set_id,
            tb_lotto_rate_set.rate_name,
            tb_lotto_rate_list.id,
            tb_lotto_rate_list.reward_type,
            tb_lotto_rate_list.play_min,
            tb_lotto_rate_list.play_max,
            tb_lotto_rate_list.limit_number,
            tb_lotto_rate_list.reward,
            tb_lotto_rate_list.comm_rate,
            tb_lotto_rate_list.partner_rate,
            tb_lotto_reward_type.description,
            tb_lotto_reward_type.reward_name,
            tb_lotto_reward_type.id AS reward_type_id
           FROM
            tb_lotto_rate_set
            INNER JOIN
            tb_lotto_rate_list
            ON
             tb_lotto_rate_set.id = tb_lotto_rate_list.set_id
            INNER JOIN
            tb_lotto_reward_type
            ON
             tb_lotto_rate_list.reward_type = tb_lotto_reward_type.id
            INNER JOIN
            tb_lotto_type
            ON
             tb_lotto_rate_set.lotto_type_id = tb_lotto_type.id
           WHERE
            tb_lotto_rate_set.lotto_type_id =  :statusLottoType', ['statusLottoType' => $statusLottoType]);
      $response = [
        'responseLotto' => $result1,
        'name' => $result1[0]->lotto_name,
        'responseList' => $result2 ? $result2 : [],
        'play_min' => $result2[0]->play_min ? $result2[0]->play_min : 0,
        'play_max' => $result2[0]->play_max ? $result2[0]->play_max : 0,
        'limit_number' => $result2[0]->limit_number ? $result2[0]->limit_number : 0,
        'id' => $statusLottoType

      ];
    } else {
      $response = [
        'responseLotto' => '',
        'name' => '',
        'responseList' => '',
      ];
    }
    return $response;
  }

  public function updateOrCreate()
  {

    try {

      extract($this->input->post());
      // dd($this->input->post());
      foreach ($rate_list as $key => $value) {
        $value['play_min'] = $data[$value['reward_type']]['play_min'];
        $value['play_max'] = $data[$value['reward_type']]['play_max'];
        $value['limit_number'] = $data[$value['reward_type']]['limit_number'];
        LottoRateList::where('id', $key)->update($value);
      }

      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
      //throw $th;
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }
    return redirect($this->routeUrl . '?statusLottoType=' . $statusLottoType);
  }


  public function destory()
  {
    extract($this->input->post());
    $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    return redirect($this->routeUrl);
  }
}
