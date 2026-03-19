<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ManageCreditController extends MY_Controller
{
  private $routeUrl;
  public function __construct($auth = true)
  {
    if ($auth) {
      parent::__construct();
      $this->authLogin();
    }
    $this->routeUrl = 'manage_credit';
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch01($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination($this->routeUrl, $resultSqlArr['totalRows']);
    $data = [
      'title' => 'จัดการเครดิต',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/manage_credit/page_managecredit', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);
    $userId = $_SESSION['users']['user_id'];
    $userChildArr = getIdChildrenByUserLvArr($userId);
    $result = Users::select('*')->whereIn('id', $userChildArr);
    if (!empty($keyword)) {
      $result = $result->orWhere('tb_users.username', 'like', "$keyword%");
    }
    $totalRows = $result->count();
    $resultRows = $result->offset($perPage - 1)->limit(10)->get();

    $response = [
      'totalRows' => $totalRows,
      'resultRows' => $resultRows
    ];
    return $response;
  }

  public function handleManagecredit($request, $userId)
  {
    extract($request);
    if ($mode == 'deposit') {
      /**=================credit-user=============================*/
      $userNameWithdraw = getUsernameById($userId);
      $userNameDeposit = getUsernameById($id);
      $balanceWithdraw = floatval($data['balance_withdraw']) - floatval($data['amount_deposit']);
      LottoFinanceHistory::create([
        'user_id' => $userId,
        'trans_date' => date('Y-m-d H:i:s'),
        'withdraw' => $data['amount_deposit'],
        'deposit' => 0,
        'balance' => $balanceWithdraw,
        'note' => 'เติมเครดิตให้ ' . $userNameDeposit,
        'create_user' => $userId,
        'sts' => 1
      ]);
      $findUserWithdraw = Users::find($userId);
      $findUserWithdraw->credit_balance = $balanceWithdraw;
      $findUserWithdraw->save();

      $findUserDeposit = Users::find($id);
      $findUserDeposit->credit_balance = $data['balance_deposit'] + $data['amount_deposit'];
      $findUserDeposit->save();

      LottoFinanceHistory::create([
        'user_id' => $id,
        'trans_date' => date('Y-m-d H:i:s'),
        'withdraw' => 0,
        'deposit' => $data['amount_deposit'],
        'balance' => $data['balance_deposit'] + $data['amount_deposit'],
        'note' => 'ถูกเติมเครดิตจาก ' . $userNameWithdraw,
        'create_user' => $userId,
        'sts' => 1
      ]);
      /**=================End credit-user=============================*/
    } else {
      $userNameWithdraw = getUsernameById($userId);
      $findUserWithdraw = Users::find($id);
      $findUserWithdraw->credit_balance = $data['balance_deposit'] - $data['amount_deposit'];
      $findUserWithdraw->save();

      LottoFinanceHistory::create([
        'user_id' => $id,
        'trans_type' => 2,
        'trans_date' => date('Y-m-d H:i:s'),
        'withdraw' => $data['amount_deposit'],
        'deposit' => 0,
        'balance' => $data['balance_deposit'] - $data['amount_deposit'],
        'note' => 'ถอนเครดิตจาก ' . $userNameWithdraw,
        'create_user' => $userId,
        'sts' => 1
      ]);
    }
  }

  public function updateOrCreate()
  {
    try {
      $userId = $this->session->userdata('users')['user_id'];
      $this->handleManagecredit($this->input->post(), $userId);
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
    $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    return redirect($this->routeUrl);
  }
}
