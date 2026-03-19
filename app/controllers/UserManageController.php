<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UserManageController extends MY_Controller
{
  private $routeUrl;
  public function __construct($auth = true)
  {
    parent::__construct();
    if ($auth) {
      $this->authLogin();
    }
    $this->routeUrl = 'users_manage';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch01($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination('users_manage', $resultSqlArr['totalRows']);

    $data = [
      'title' => 'ข้อมูลผู้ใช้ระบบ',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'dataTableArr' => $resultSqlArr['resultRows']->toArray(),
      'genRefId' => $this->genRefId(),
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/user_manage/page_usermanage', $data);
  }

  public function show($id)
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch01($request);
    $resultSqlArr = $this->handleQuery($searchCondition, $id);
    $this->handlePagination('users_manage', $resultSqlArr['totalRows']);
    $resultParent = Users::find($id);
    $data = [
      'title' => 'ข้อมูลผู้ใช้ระบบ',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'dataTableArr' => $resultSqlArr['resultRows']->toArray(),
      'genRefId' => $this->genRefId(),
      'resultParent' => $resultParent,
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/user_manage/page_usermanage', $data);
  }

  public function handleQuery($condition, $user = null)
  {

    extract($condition);
    $userId = empty($user) ? $_SESSION['users']['user_id'] : $user;

    $result = UsersLevel::select('tb_users.*')
      ->where('tb_users_level.user_id_parent', $userId);

    $result = $result->join('tb_users', 'tb_users_level.user_id', '=', 'tb_users.id')
      ->join('tb_role_user', 'tb_users_level.user_id', '=', 'tb_role_user.user_id');
    if (!empty($keyword)) {
      $result = $result->orWhere('tb_users.username', 'like', "$keyword%")
        ->orWhere('tb_users.firstname', 'like', "$keyword%")
        ->orWhere('tb_users.ref_id', 'like', "$keyword%")
        ->orWhere('tb_users.lastname', 'like', "$keyword%")
        ->orWhere('tb_users.tel', 'like', "$keyword%")
        ->orWhere('tb_users.email', 'like', "$keyword%");
    }

    if ($statusUser != 0) {
      $result = $result->where('tb_users.sts', $statusUser);
    }

    if ($statusRole != 0) {
      $result = $result->where('tb_role_user.role_id', $statusRole);
    }

    $totalRows = $result->count();
    $resultRows = $result->offset($perPage - 1)->limit(10)->get();

    $response = [
      'totalRows' => $totalRows,
      'resultRows' => $resultRows
    ];
    return $response;
  }

  public function handleUpdateOrCreate($request, $userId, $userTypeName)
  {
    extract($request);

    $data['updated_by'] = $userId;
    $dataBankAccount['updated_by'] = $userId;
    if ($password != 'xxxxxxxx') {
      $encryptPass = $this->encryption->encrypt($password);
      $data['password_digest'] = $encryptPass;
    }

    $users = Users::updateOrCreate(
      ['id' => $id],
      $data
    );

    if (empty($users->created_by)) {
      $users->created_by = $userId;
      $users->credit_balance = $users->credit;
      $users->save();
      /* ========== Notify user ========== */
      $this->setNotifyUserByRole(4, 'มีการเพิ่มข้อมูลผู้ใช้งานระบบ');
      /* ========== Notify user ========== */
    }

    if ($mode == 'create') {
      /**=================credit-user=============================*/
      $userNameWithdraw = getUsernameById($userId);
      $userNameDeposit = getUsernameById($users->id);
      $balanceWithdraw = floatval($creditWithdraw) - floatval($data['credit']);
      LottoFinanceHistory::create([
        'user_id' => $userId,
        'trans_date' => date('Y-m-d H:i:s'),
        'withdraw' => $data['credit'],
        'deposit' => 0,
        'balance' => $balanceWithdraw,
        'note' => 'เติมเครดิตให้ ' . $userNameDeposit,
        'create_user' => $userId,
        'sts' => 1
      ]);
      $findUserWithdraw = Users::find($userId);
      $findUserWithdraw->credit_balance = $balanceWithdraw;
      $findUserWithdraw->save();

      LottoFinanceHistory::create([
        'user_id' => $users->id,
        'trans_date' => date('Y-m-d H:i:s'),
        'withdraw' => 0,
        'deposit' => $data['credit'],
        'balance' => $data['credit'],
        'note' => 'ถูกเติมเครดิตจาก ' . $userNameWithdraw,
        'create_user' => $userId,
        'sts' => 1
      ]);
      /**=================End credit-user=============================*/
    }

    $roleUsers = RoleUser::updateOrCreate(
      ['user_id' => $users->id],
      ['user_id' => $users->id, 'role_id' => $statusRole, 'updated_by' => $userId]
    );

    if (empty($roleUsers->created_by)) {
      $roleUsers->created_by = $userId;
      $roleUsers->save();
    }

    if ($mode == 'edit') {
      LottoRewardConfig::where('user_id', $id)->delete();
    }

    if ($swicth_parent_type_user == true && !empty($parent_type_user)) {
      $userIdCompany = null;
      $userIdMaster = null;
      $userIdAgent = null;
      $userIdSubAgent = null;

      switch ($users->typeUser->type_name) {
        case 'Senior':
          $userIdCompany = $parent_type_user;
          break;
        case 'Master':
          $userIdMaster = $parent_type_user;
          $resMaster = UsersLevel::where('user_id', $parent_type_user)->first();
          $userIdCompany = $resMaster->user_id_parent;
          break;
        case 'Agent':
          $userIdAgent = $parent_type_user;
          $resMaster = UsersLevel::where('user_id', $parent_type_user)->first();
          $userIdMaster = $resMaster->user_id_parent;
          $resCompany = UsersLevel::where('user_id', $userIdMaster)->first();
          $userIdCompany = $resCompany->user_id_parent;
          break;
        case 'User':
          if ($userTypeName != 'Agent') {
            $parent_type_user =  $userId;
            if ($userTypeName === 'Company') {
              $userIdCompany = $userId;
            } else if ($userTypeName === 'Senior') {
              $userIdMaster = $userId;
            } else if ($userTypeName === 'Master') {
              $userIdAgent = $userId;
            }
          } else {
            $userIdSubAgent = $parent_type_user;
            $resAgent = UsersLevel::where('user_id', $userIdSubAgent)->first();
            $userIdAgent = $resAgent->user_id_parent;
            $resMaster = UsersLevel::where('user_id', $userIdAgent)->first();
            $userIdMaster = $resMaster->user_id_parent;
            $resCompany = UsersLevel::where('user_id', $userIdMaster)->first();
            $userIdCompany = $resCompany->user_id_parent;
          }

          break;
      }

      UsersLevel::updateOrCreate(
        ['user_id' => $users->id],
        [
          'user_id' => $users->id,
          'user_id_parent' => $parent_type_user,
          'user_id_company' => $userIdCompany,
          'user_id_master' => $userIdMaster,
          'user_id_agent' => $userIdAgent,
          'user_id_subagent' => $userIdSubAgent
        ]
      );
    }

    if (!empty($lottoConfig)) {


      foreach ($lottoConfig as  $val) {
        if (!empty($val['check_lotto_type'])) {

          foreach ($val['check_rate'] as $key => $value2) {
            $resultRateListArr = LottoRateList::where('set_id', $key)->get();
            foreach ($resultRateListArr as  $valueR) {
              $dataInsert = [
                'user_id' => empty($users->id) ? 0 : $users->id,
                'lotto_type' => $val['check_lotto_type'],
                'rate_set_id' => $key,
                'rate_list_id' => $valueR->id,
                'lotto_reward_type' => $valueR->reward_type,
                'play_min' => $play_lotto[intval($val['check_lotto_type'])][intval($valueR->reward_type)]['play_min'],
                'play_max' => $play_lotto[intval($val['check_lotto_type'])][intval($valueR->reward_type)]['play_max'],
                'limit_number' =>  $play_lotto[intval($val['check_lotto_type'])][intval($valueR->reward_type)]['limit_number'],
                'figth_max' => $play_lotto[intval($val['check_lotto_type'])][intval($valueR->reward_type)]['figth_max'],
                'reward' => $valueR->reward,
                'comm_rate' => $valueR->comm_rate,
                'partner_rate' => empty($val['partner_rate']) ? 100 : $val['partner_rate'],
                'use_flag' => $value2
              ];

              LottoRewardConfig::create($dataInsert);
            }
          }
        }
      }
      $this->updateDiscountSetting($request, $users->id);
    }

    return ['users' => $users];
  }

  public function updateOrCreate()
  {
    try {
      $userId = $this->session->userdata('users')['user_id'];
      $userTypeName = $this->session->userdata('users')['type_name'];
      $this->handleUpdateOrCreate($this->input->post(), $userId, $userTypeName);
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
      //throw $th;
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }

    return redirect($this->routeUrl);
  }

  public function create()
  {
    $userId = $_SESSION['users']['user_id'];
    $lottoType = LottoType::Active()->get();
    $creditBalance = getCreditBalanceByUser($userId);
    $lottoUserConfig = LottoRewardConfig::where('user_id', $userId)->get();
    $dataDiscountSetting = $this->getDataDiscountSetting($userId);
    $data = [
      'mode' => 'create',
      'genRefId' => $this->genRefId(),
      'lottoType' => $lottoType,
      'lottoUserConfig' => $lottoUserConfig,
      'dataDiscount' => $dataDiscountSetting,
      'creditBalance' => $creditBalance,
      'data' => []
    ];
    $this->viewRender('/pages/user_manage/form_usermanage', $data);
  }

  public function edit($id)
  {
    $userId = $_SESSION['users']['user_id'];
    $lottoType = LottoType::Active()->get();
    $lottoUserConfig = LottoRewardConfig::where('user_id', $id)->get();
    $lottoConfigCheckRate = LottoRewardConfig::select('lotto_type', 'rate_set_id', 'partner_rate', 'use_flag')
      ->where('user_id', $id)
      ->groupBy('rate_set_id')->get();
    $creditBalance = getCreditBalanceByUser($userId);
    $users = Users::find(intval($id));
    $dataDiscountSetting = $this->getDataDiscountSetting($id);
    $data = [
      'mode' => 'edit',
      'id' => $id,
      'lottoType' => $lottoType,
      'lottoUserConfig' => $lottoUserConfig,
      'lottoConfigCheckRate' => $lottoConfigCheckRate,
      'dataDiscount' => $dataDiscountSetting,
      'creditBalance' => $creditBalance,
      'data' => $users
    ];
    $this->viewRender('/pages/user_manage/form_usermanage', $data);
  }

  public function handleUserCredit($request, $userId)
  {
    extract($request);
    //withdraw
    $balanceWithdraw = $data['balance_withdraw'] - $data['amount_deposit'];
    $userNameWithdraw = getUsernameById($data['userid_withdraw']);
    $userNameDeposit = getUsernameById($data['userid_deposit']);
    LottoFinanceHistory::create([
      'user_id' => $data['userid_withdraw'],
      'trans_date' => date('Y-m-d H:i:s'),
      'withdraw' => $data['amount_deposit'],
      'deposit' => 0,
      'balance' => $balanceWithdraw,
      'note' => 'เติมเครดิตให้ ' . $userNameDeposit,
      'create_user' => $userId,
      'sts' => 1
    ]);
    $findUserWithdraw = Users::find($data['userid_withdraw']);
    $findUserWithdraw->credit_balance = $balanceWithdraw;
    $findUserWithdraw->save();
    //deposit
    $balanceDeposit = $data['balance_deposit'] + $data['amount_deposit'];
    $findUserDeposit = Users::find($data['userid_deposit']);
    $findUserDeposit->credit_balance = $balanceDeposit;
    $findUserDeposit->save();
    LottoFinanceHistory::create([
      'user_id' => $data['userid_deposit'],
      'trans_date' => date('Y-m-d H:i:s'),
      'withdraw' => 0,
      'deposit' => $data['amount_deposit'],
      'balance' => $balanceDeposit,
      'note' => 'ถูกเติมเครดิตจาก ' . $userNameWithdraw,
      'create_user' => $userId,
      'sts' => 1
    ]);
  }

  public function userCredit()
  {
    try {
      $userId = $_SESSION['users']['user_id'];
      $this->handleUserCredit($this->input->post(), $userId);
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
    $result = Users::find($id);
    $result->sts = 2;
    $result->save();

    $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    return redirect($this->routeUrl);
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

  public function getUserType()
  {
    extract($this->input->post());
    $findUserType = UsersType::whereIn('level_priority', $userType)->first();
    $result = Users::where('type_user', $findUserType->id)->with('typeUser')->get();
    echo $result->toJson();
  }

  public function apiResetpassword()
  {
    extract($this->input->post());
    try {
      $encryptPass = $this->encryption->encrypt($password);
      $findUser = Users::find($userId);
      $findUser->password_digest = $encryptPass;
      $findUser->save();
      echo json_encode(['status' => 'success']);
    } catch (\Throwable $th) {
      echo json_encode(['status' => 'faild']);
    }
  }
}
