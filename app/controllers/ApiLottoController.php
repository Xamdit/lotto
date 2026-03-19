<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class ApiLottoController extends MY_Controller
{

  private $viewNamberResulted = 'waview_namber_data_resulted';
  private $viewNamberCurrent = 'waview_namber_data_current';

  public function sqlViewNamberData()
  {
    $sqlSumWinnerAmount = "SUM(IF(:viewtable.winner_flg = 1,:viewtable.winner_amount,0))";
    $sqlSumComm = "SUM(:viewtable.comm)";
    return $sqlSumComm . " as comm," .
      "SUM(:viewtable.aff_amount) as affiliate, " .
      "SUM(:viewtable.amount) as amount, " .
      $sqlSumWinnerAmount . " as winner_amount," .
      "SUM(:viewtable.amount)-" . $sqlSumComm . " -" . $sqlSumWinnerAmount . " as net_amount";
  }


  public function getReportWinLost($userCompanyId, $request, $viewTable)
  {
    extract($request);
    $sql = "'lotto' as code,tb_lotto_type.lotto_name,tb_lotto_type.id," . $this->sqlViewNamberData($viewTable);
    $sql = str_replace(':viewtable', $viewTable, $sql);
    $result = ViewNumberResult::select(DB::raw($sql))
      ->where($viewTable . '.user_id_company', $userCompanyId)
      ->leftJoin('tb_lotto_type', $viewTable . '.lotto_type', 'tb_lotto_type.id')
      ->whereBetween($viewTable . '.lotto_date', [$start_date, $end_date])
      ->groupBy($viewTable . '.lotto_type')
      ->get();

    return $result->toArray();
  }


  public function getReportPlayer($userCompanyId, $request, $viewTable)
  {
    extract($request);
    $sql = "'lotto' as code,tb_lotto_type.lotto_name," .
      "tb_users.username," .
      "u2.username as username_partner," .
      $this->sqlViewNamberData($viewTable);
    $sql = str_replace(':viewtable', $viewTable, $sql);
    $this->sendLine($sql);
    $result = ViewNumberResult::select(DB::raw($sql))
      ->where('waview_namber_data_resulted.user_id_company', $userCompanyId)
      ->leftJoin('tb_lotto_type', 'waview_namber_data_resulted.lotto_type', 'tb_lotto_type.id')
      ->leftJoin('tb_users', 'waview_namber_data_resulted.user_key', 'tb_users.id')
      ->leftJoin('tb_users as u2', 'waview_namber_data_resulted.user_id_company', 'u2.id')
      ->whereBetween('waview_namber_data_resulted.lotto_date', [$start_date, $end_date])
      ->groupBy('waview_namber_data_resulted.user_key')
      ->get();
    return $result->toArray();
  }

  public function checkObjDb($viewTable)
  {
    if ($viewTable == 'waview_namber_data_resulted') {
      return new ViewNumberResult;
    } else if ($viewTable == 'waview_namber_data_current') {
      return new ViewNumberCurrent;
    }
  }

  public function getReportLottoSummary($userCompanyId, $request, $viewTable)
  {
    extract($request);
    if ($mode_type === 'current') {
      $viewTable = 'waview_namber_data_current';
    } else {
      $viewTable = 'waview_namber_data_resulted';
    }
    $ObjDB = $this->checkObjDb($viewTable);

    $resGroup = LottoGroup::get()->toArray();
    $dataNew = [];
    foreach ($resGroup as $key => $val) {

      $dataNew[$key] = [
        'lotto_group_id' => $val['lotto_group_id'],
        'lotto_group_name' => $val['group_name'],
        'reward_group_id' => $val['reward_group_id'],
        'lotto_group_is_on' => true,
      ];

      // $sql = "'lotto' as code,tb_lotto_type.lotto_name," .
      //     "tb_users.username," .
      //     ":viewtable.lotto_type," .
      //     "u2.username as username_partner," .
      //     $this->sqlViewNamberData($viewTable);
      // $sql = str_replace(':viewtable', $viewTable, $sql);

      // $result = $ObjDB::select(DB::raw($sql))
      //     ->where($viewTable . '.user_id_company', $userCompanyId)
      //     ->leftJoin('tb_lotto_type', $viewTable . '.lotto_type', 'tb_lotto_type.id')
      //     ->leftJoin('tb_users', $viewTable . '.user_key', 'tb_users.id')
      //     ->leftJoin('tb_users as u2', $viewTable . '.user_id_company', 'u2.id')
      //     ->where($viewTable . '.lotto_date', $lotto_date)
      //     ->where('tb_lotto_type.lotto_group_id', $val['lotto_group_id'])
      //     ->groupBy($viewTable . '.user_key')
      // 	->get();

      $result = LottoType::select('*')
        ->where('lotto_group_id', $val['lotto_group_id'])
        ->get();

      $dataNew[$key]['lotto_detail'] = $result->toArray();
    }
    return $dataNew;
  }

  public function getReportLottoSummaryCategory($userCompanyId, $request, $viewTable)
  {
    extract($request);
    if ($mode_type === 'current') {
      $viewTable = 'waview_namber_data_current';
    } else {
      $viewTable = 'waview_namber_data_resulted';
    }
    $ObjDB = $this->checkObjDb($viewTable);
    $resGroup = LottoGroup::where('lotto_group_id', $lotto_group_id)->get()->toArray();
    $dataNew = [];
    foreach ($resGroup as $key => $val) {

      $dataNew[$key] = [
        'lotto_group_id' => $val['lotto_group_id'],
        'lotto_group_name' => $val['group_name'],
        'reward_group_id' => $val['reward_group_id'],
        'lotto_group_is_on' => true,
      ];

      // $sql = "'lotto' as code,tb_lotto_type.lotto_name," .
      //     "tb_users.username," .
      //     "u2.username as username_partner," .
      //     "tb_lotto_reward_type.description," .
      //     $this->sqlViewNamberData($viewTable);
      // $sql = str_replace(':viewtable', $viewTable, $sql);
      // $result = $ObjDB::select(DB::raw($sql))
      //     ->where($viewTable . '.user_id_company', $userCompanyId)
      //     ->leftJoin('tb_lotto_type', $viewTable . '.lotto_type', 'tb_lotto_type.id')
      //     ->leftJoin('tb_users', $viewTable . '.user_key', 'tb_users.id')
      //     ->leftJoin('tb_users as u2', $viewTable . '.user_id_company', 'u2.id')
      //     ->leftJoin('tb_lotto_reward_type', $viewTable . '.lotto_reward_type', 'tb_lotto_reward_type.id')
      //     ->where($viewTable . '.lotto_date', $lotto_date)
      //     ->where('tb_lotto_type.lotto_group_id', $val['lotto_group_id'])
      //     ->where($viewTable . '.lotto_type', $lotto_type)
      //     ->groupBy($viewTable . '.lotto_reward_type')
      //     ->get();

      // $dataNew[$key]['lotto_detail'] = $result->toArray();
      $result = LottoType::select('*')
        ->where('lotto_group_id', $val['lotto_group_id'])
        ->get();
      $dataNew[$key]['lotto_detail'] = $result->toArray();
    }
    return $dataNew;
  }

  public function getReportLottoSummaryNumber($userCompanyId, $request, $viewTable)
  {
    extract($request);
    if ($mode_type === 'current') {
      $viewTable = 'waview_namber_data_current';
    } else {
      $viewTable = 'waview_namber_data_resulted';
    }
    $ObjDB = $this->checkObjDb($viewTable);

    $resGroup = LottoGroup::where('lotto_group_id', $lotto_group_id)->get()->toArray();
    $resRewardType = LottoRewardType::where('reward_group_id', $resGroup[0]['reward_group_id'])->get()->toArray();
    $dataNew = [];
    foreach ($resGroup as $key => $val) {

      $dataNew[$key] = [
        'lotto_group_id' => $val['lotto_group_id'],
        'lotto_group_name' => $val['group_name'],
        'reward_group_id' => $val['reward_group_id'],
        'lotto_group_is_on' => true,
        'lotto_reward_detail' => $resRewardType,
        'lotto_detail' => [],
      ];

      $sql = "'lotto' as code,tb_lotto_type.lotto_name," .
        ":viewtable.lotto_reward_type," .
        "tb_users.username," .
        "u2.username as username_partner," .
        "tb_lotto_reward_type.description," .
        "tb_lotto_reward_type.reward_name";
      $this->sqlViewNamberData($viewTable);
      $sql = str_replace(':viewtable', $viewTable, $sql);
      $result = $ObjDB::select(DB::raw($sql))
        ->where($viewTable . '.user_id_company', $userCompanyId)
        ->leftJoin('tb_lotto_type', $viewTable . '.lotto_type', 'tb_lotto_type.id')
        ->leftJoin('tb_users', $viewTable . '.user_key', 'tb_users.id')
        ->leftJoin('tb_users as u2', $viewTable . '.user_id_company', 'u2.id')
        ->leftJoin('tb_lotto_reward_type', $viewTable . '.lotto_reward_type', 'tb_lotto_reward_type.id')
        ->where($viewTable . '.lotto_date', $lotto_date)
        ->where('tb_lotto_type.lotto_group_id', $val['lotto_group_id'])
        ->where($viewTable . '.lotto_type', $lotto_type)
        ->groupBy($viewTable . '.lotto_reward_type')
        ->get();

      foreach ($result->toArray() as $key2 => $val2) {
        $sql2 = ":viewtable.numbers," .
          "SUM(:viewtable.amount) as amount," .
          "SUM(:viewtable.aff_amount) as affiliate," .
          "SUM(:viewtable.amount)-SUM(:viewtable.reward)-SUM(:viewtable.aff_amount) as  net_amount," .
          "SUM(:viewtable.winner_amount) as  winner_amount";
        $sql2 = str_replace(':viewtable', $viewTable, $sql2);
        $result2 = $ObjDB::select(DB::raw($sql2))
          ->leftJoin('tb_lotto_type', $viewTable . '.lotto_type', 'tb_lotto_type.id')
          ->where($viewTable . '.lotto_date', $lotto_date)
          ->where('tb_lotto_type.lotto_group_id', $val['lotto_group_id'])
          ->where($viewTable . '.lotto_reward_type', $val2['lotto_reward_type'])
          ->groupBy($viewTable . '.lotto_reward_type')
          ->get();
        $dataNew[$key]['lotto_detail'][] = ['key' => $val2['reward_name'], 'value' => $result2->toArray()];
      }

      foreach ($result->toArray() as $key2 => $val2) {
        $sql2 = ":viewtable.numbers," .
          "SUM(:viewtable.amount) as amount," .
          "count(:viewtable.numbers) as numbrt_cnt," .
          "SUM(:viewtable.winner_amount) as  winner_amount";
        $sql2 = str_replace(':viewtable', $viewTable, $sql2);
        $result2 = $ObjDB::select(DB::raw($sql2))
          ->leftJoin('tb_lotto_type', $viewTable . '.lotto_type', 'tb_lotto_type.id')
          ->where($viewTable . '.lotto_date', $lotto_date)
          ->where($viewTable . '.data_flg', $flag)
          ->where('tb_lotto_type.lotto_group_id', $val['lotto_group_id'])
          ->where($viewTable . '.lotto_reward_type', $val2['lotto_reward_type'])
          ->groupBy($viewTable . '.lotto_reward_type')
          ->groupBy($viewTable . '.numbers')
          ->orderBy($viewTable . '.winner_amount', 'desc')
          ->get();
        $dataNew[$key]['lotto_detail_number'][] = ['key' => $val2['reward_name'], 'value' => $result2->toArray()];
      }
    }
    return $dataNew;
  }

  public function getReportLottoSummaryMember($userCompanyId, $request, $viewTable)
  {
    extract($request);
    if ($mode_type === 'current') {
      $viewTable = 'waview_namber_data_current';
    } else {
      $viewTable = 'waview_namber_data_resulted';
    }
    $ObjDB = $this->checkObjDb($viewTable);
    $resGroup = LottoGroup::where('lotto_group_id', $lotto_group_id)->get()->toArray();
    $dataNew = [];
    foreach ($resGroup as $key => $val) {

      $dataNew[$key] = [
        'lotto_group_id' => $val['lotto_group_id'],
        'lotto_group_name' => $val['group_name'],
        'reward_group_id' => $val['reward_group_id'],
        'lotto_group_is_on' => true,
      ];

      $sql = "'lotto' as code," .
        "tb_users.username," .
        ":viewtable.data_id," .
        ":viewtable.date_time_add," .
        "u2.username as username_partner," .
        "tb_lotto_type.lotto_name," .
        "COUNT(*) as count_amount," .
        $this->sqlViewNamberData($viewTable);
      $sql = str_replace(':viewtable', $viewTable, $sql);
      $result = $ObjDB::select(DB::raw($sql))
        ->where($viewTable . '.user_id_company', $userCompanyId)
        ->leftJoin('tb_lotto_type', $viewTable . '.lotto_type', 'tb_lotto_type.id')
        ->leftJoin('tb_users', $viewTable . '.user_key', 'tb_users.id')
        ->leftJoin('tb_users as u2', $viewTable . '.user_id_company', 'u2.id')
        ->leftJoin('tb_lotto_reward_type', $viewTable . '.lotto_reward_type', 'tb_lotto_reward_type.id')
        ->where($viewTable . '.lotto_date', $lotto_date)
        ->where('tb_lotto_type.lotto_group_id', $val['lotto_group_id'])
        ->where($viewTable . '.lotto_type', $lotto_type)
        ->groupBy($viewTable . '.data_id')
        ->groupBy($viewTable . '.lotto_reward_type')
        ->get();

      $dataNew[$key]['lotto_detail'] = $result->toArray();
    }
    return $dataNew;
  }

  public function getReportLottoSetting()
  {
    $resGroup = LottoGroup::get()->toArray();
    $dataNew = [];
    foreach ($resGroup as $key => $val) {

      $dataNew[$key] = [
        'lotto_group_id' => $val['lotto_group_id'],
        'lotto_group_name' => $val['group_name'],
        'reward_group_id' => $val['reward_group_id'],
        'lotto_group_is_on' => true,
      ];
      $result = LottoType::select('*')
        ->where('lotto_group_id', $val['lotto_group_id'])
        ->get();

      $dataNew[$key]['lotto_detail'] = $result->toArray();
    }
    return $dataNew;
  }

  public function getReportLottoSettingById($lottoTypeId)
  {
    $result = LottoType::find($lottoTypeId);
    return $result->toArray();
  }

  public function getReportLottoConfigById($userId, $lottoTypeId)
  {
    $result = LottoRewardConfig::where([
      'user_id' => $userId,
      'lotto_type' => $lottoTypeId
    ])->with('lottoRewardType')->get();
    return $result->toArray();
  }

  public function getReportLottoConfigLimitById($userId, $lottoTypeId)
  {
    $resArr = [];
    $resLottoType = LottoType::find($lottoTypeId);
    $resRewardType = LottoRewardType::where('reward_group_id', $resLottoType->reward_group_id)->get();

    foreach ($resRewardType as $key => $val) {
      $result = LottoRewardConfigLimit::where([
        'user_id' => $userId,
        'lotto_type' => $lottoTypeId,
        'lotto_reward_type' => $val->id
      ])->get();
      $resArr[$key]['lotto_reward_type'] = $val->toArray();
      $resArr[$key]['lotto_config_limit'] = $result->toArray();
    }

    return $resArr;
  }

  public function getReportLottoAlliance($userIdParent)
  {
    $result = UsersLevel::select(DB::raw("tb_users_level.*,IFNULL((SELECT SUM(sub1.amount) FROM tb_lotto_number_data sub1 WHERE sub1.user_id = tb_users_level.user_id),0) as amount,IFNULL((SELECT SUM(IFNULL(sub1.comm,0)) FROM tb_lotto_number_data sub1 WHERE sub1.user_id = tb_users_level.user_id),0) as comm"))
      ->where([
        'tb_users_level.user_id_parent' => $userIdParent
      ])
      ->with('UserId')
      ->get();
    return $result->toArray();
  }

  public function getReportLottoAllianceSettingBonus($userId)
  {
    $result = LottoRewardConfig::select('user_id', 'affiliate_rate', 'lotto_type')
      ->where([
        'user_id' => $userId
      ])->groupBy('lotto_type')
      ->with('lottoType', 'user')
      ->get();
    return $result->toArray();
  }


  public function apiReportWinLost()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportWinLost($userId, $_POST, $this->viewNamberResulted)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportPlayer()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportPlayer($userId, $_POST, $this->viewNamberResulted)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoSummary()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSummary($userId, $_POST, $this->viewNamberResulted)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoRemain()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'ulsuccess',
        'rest' => $this->getReportLottoSummary($userId, $_POST, $this->viewNamberCurrent)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoSummaryCategory()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSummaryCategory($userId, $_POST, $this->viewNamberResulted)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoRemainCategory()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSummaryCategory($userId, $_POST, $this->viewNamberCurrent)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoSummaryNumber()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSummaryNumber($userId, $_POST, $this->viewNamberResulted)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoRemainNumber()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSummaryNumber($userId, $_POST, $this->viewNamberCurrent)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoSummaryMember()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSummaryMember($userId, $_POST, $this->viewNamberResulted)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoRemainMember()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSummaryMember($userId, $_POST, $this->viewNamberCurrent)
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoSetting()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = 2;
      $userId = 2;
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $this->getReportLottoSetting()
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoSettingManage()
  {
    header('Content-Type: application/json');
    try {
      extract($_POST);

      $decodedArray = 2;
      $userId = 2;

      $resultLottoType = $this->getReportLottoSettingById($lotto_type_id);
      $resultLottoConfig = $this->getReportLottoConfigById($userId, $lotto_type_id);
      $resultLottoConfigLimit = $this->getReportLottoConfigLimitById($userId, $lotto_type_id);
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => [
          'lotto_type' => $resultLottoType,
          'lotto_config' => $resultLottoConfig,
          'lotto_config_limit' => $resultLottoConfigLimit
        ]
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoAlliance()
  {
    header('Content-Type: application/json');
    try {
      extract($_POST);

      $decodedArray = 2;
      $userId = 2;

      $resultAlliance = $this->getReportLottoAlliance($userId);
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => [
          'lotto_alliance' => $resultAlliance
        ]
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiReportLottoAllianceSettingBonus()
  {
    header('Content-Type: application/json');
    try {
      extract($_POST);

      $decodedArray = 2;
      $userId = empty($user_id) ? 2 : $user_id;

      $resultAlliance = $this->getReportLottoAllianceSettingBonus($userId);
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => [
          'lotto_alliance' => $resultAlliance
        ]
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }


  public function setAllianceSettingBonus($userId, $data)
  {
    extract($data);
    if (count($affiliaterate) == 0) {
      return false;
    } else {
      foreach ($affiliaterate as $key => $val) {
        LottoRewardConfig::where([
          'user_id' => $userId,
          'lotto_type' => $key
        ])
          ->update(['affiliate_rate' => $val]);
      }
      return true;
    }
  }
  public function apiUpdateLottoAllianceSettingBonus()
  {
    header('Content-Type: application/json');
    try {
      extract($_POST);

      $decodedArray = 2;
      $userId = empty($user_id) ? 2 : $user_id;

      $result = $this->setAllianceSettingBonus($userId, $_POST);

      if (!$result) {
        throw new Exception("update data faild.");
      }
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'update data success',
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function setLottoSetting($userId, $data)
  {
    extract($data);
    if (count($lotto_config) == 0) {
      return false;
    }

    try {

      foreach ($lotto_type as $key => $val) {
        LottoType::where('id', $val['id'])
          ->update([
            'profit_min' => $val['profit_min'],
            'profit_max' => $val['profit_max'],
          ]);
      }

      foreach ($lotto_config as $key => $val) {
        LottoRewardConfig::where('id', $key)
          ->update([
            'play_min' => $val['play_min'],
            'play_max' => $val['play_max'],
            'reward' => $val['reward'],
            'use_flag' => empty($val['use_flag']) ? 0 : 1
          ]);
      }

      foreach ($lotto_limit as $key => $val) {
        LottoRewardConfigLimit::where('id', $key)
          ->update($val);
      }
      return true;
    } catch (Exception $e) {
      return false;
    }
  }


  public function apiUpdateLottoSetting()
  {
    header('Content-Type: application/json');
    try {
      extract($_POST);

      $decodedArray = 2;
      $userId = empty($user_id) ? 2 : $user_id;

      $result = $this->setLottoSetting($userId, $_POST);

      if (!$result) {
        throw new Exception("update data faild.");
      }
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'update data success',
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function getLottoDate()
  {

    header('Content-Type: application/json');
    try {
      extract($_POST);

      $lottoType = empty($lotto_type) ?  0 : $lotto_type;

      $result = LottoDate::select('tb_lotto_date.*', 'tb_lotto_type.lotto_name')
        ->leftJoin('tb_lotto_type', 'tb_lotto_date.lotto_type', 'tb_lotto_type.id')
        ->where('lotto_type', $lottoType)->Active()->get();

      if (!$result) {
        throw new Exception("get data faild.");
      }
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'data' => $result->toArray(),
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function getLottoDeprive()
  {
    header('Content-Type: application/json');
    try {
      extract($_POST);
      2;
      $result = LottoDeprive::select('tb_lotto_deprive.*', 'tb_lotto_type.lotto_name', 't2.reward_name', 't2.description')
        ->leftjoin('tb_lotto_type', 'tb_lotto_deprive.lotto_type', 'tb_lotto_type.id')
        ->leftjoin('tb_lotto_reward_type as t2', 'tb_lotto_deprive.lotto_reward_type', 't2.id');

      if (!empty($lotto_type)) {
        $result = $result->where('tb_lotto_deprive.lotto_type', $lotto_type);
      }

      if (!empty($lotto_date)) {
        $result = $result->where('tb_lotto_deprive.lotto_date', $lotto_date);
      }

      $result = $result->get();

      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'data' => $result->toArray(),
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function lottoDepriveUpdateOrCreate()
  {
    header('Content-Type: application/json');
    try {
      extract($_POST);
      $decodedArray = 2;
      if (empty($data['user_id'])) {
        $data['user_id'] = 2;
      }
      LottoDeprive::updateOrCreate(
        ['id' => $id],
        $data
      );
      $txt = '';
      if ($id) {
        $txt = 'update';
      } else {
        $txt = 'create';
      }
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => $txt . ' success',
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function lottoDepriveDestory()
  {
    header('Content-Type: application/json');

    try {
      extract($_POST);

      $result = LottoDeprive::find($id)->delete();

      if (!$result) {
        throw new Exception("get data faild.");
      }
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'delete success'
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  ///Fix Api for server pol
  public function getLottoTypeApi($auth = null)
  {
    header("Access-Control-Allow-Origin: *");
    header('Content-Type: application/json');

    if ($auth === 'serverpol' && !empty($auth)) {

      $result = LottoType::select('*')
        ->where('sts', 1)
        ->where('id', '<', 47)
        ->orwhere('id', '>', 135)
        ->get();
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'data' => $result->toArray()
      ]);
    } else {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => 'Error'
      ]);
    }
  }

  public function getLottoTypeApiById($auth = null, $id = null)
  {
    header("Access-Control-Allow-Origin: *");
    header('Content-Type: application/json');
    if ($auth === 'serverpol' && !empty($auth) && !empty($id)) {
      $result = LottoType::find($id);
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'data' => $result
      ]);
    }
  }

  public function saveResultLotto($auth = null)
  {
    header("Access-Control-Allow-Origin: *");
    header('Content-Type: application/json');
    if ($auth === 'serverpol' && !empty($auth)) {
      extract($_POST);
      $data = json_decode(file_get_contents('php://input'));
      $result =  DB::insert('insert into tb_lotto_result (lotto_type, special, three_up, three_tod, three_front, three_back, two_up, two_down, run_up, run_down, label,
			date_time_closed, result_date, time, user_add) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [$data->lotto_type, $data->special, $data->three_up, $data->three_tod, $data->three_front, $data->three_back, $data->two_up, $data->two_down, $data->run_up, $data->run_down, $data->label, $data->time_close, $data->lotto_date, $data->reward_time, $data->user]);
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'data' => $result
      ]);
    }
  }

  private function sendLine($sMessage)
  {
    $key = "XN0uBYDT63eRRPhjHvkCKidkLXZu9i1Riq8RVwv4tjp";
    $chOne = curl_init();
    curl_setopt($chOne, CURLOPT_URL, "https://notify-api.line.me/api/notify");
    curl_setopt($chOne, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($chOne, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($chOne, CURLOPT_POST, 1);
    curl_setopt($chOne, CURLOPT_POSTFIELDS, "message=" . $sMessage);
    $headers = array('Content-type: application/x-www-form-urlencoded', 'Authorization: Bearer ' . $key . '',);
    curl_setopt($chOne, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($chOne, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($chOne);
    if (curl_error($chOne)) {
      echo 'error:' . curl_error($chOne);
    } else {
      $result_ = json_decode($result, true);
    }
    curl_close($chOne);
  }
}
