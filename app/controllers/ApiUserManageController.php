<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

include 'application/controllers/UserManageController.php';
include 'application/controllers/ManageCreditController.php';

class ApiUserManageController extends UserManageController
{
  private $objMangeUser;
  public function __construct()
  {
    parent::__construct(false);
  }

  public function handleDecodeJWT()
  {
    $jwt = empty($_SERVER["HTTP_AUTHORIZATION"]) ? [null, null] : explode(' ', $_SERVER["HTTP_AUTHORIZATION"]);
    $key = $this->secretKey;
    $decoded = JWT::decode($jwt[1], new Key($key, 'HS256'));
    return (array) $decoded;
  }

  public function apiRegisterUsers()
  {
    header('Content-Type: application/json');
    try {
      $decodedArray = $this->handleDecodeJWT();
      $userId = $decodedArray['id'];
      $userTypeName = $decodedArray['type_name'];
      $rendomUsername = $decodedArray['name'] . "_" . $_POST['username'];
      $randomPass = $_POST['username'] . strtotime("now");
      $count = Users::where('username', $rendomUsername)->count();
      if ($count > 0) throw new Exception('Username Duplication.');

      $encryptionMethod = "AES-256-CBC";
      $secret = $this->secretKey;  //must be 32 char length
      $iv = substr($secret, 0, 16);
      $encryptedMessage = openssl_encrypt($randomPass, $encryptionMethod, $secret, 0, $iv);

      $findUserWithdraw = Users::find($userId);

      $data = [
        'id' => 0,
        'mode' => $_POST['mode'],
        'password' => $randomPass,
        'data' => [
          'ref_id' => $this->genRefId(),
          'username' => $rendomUsername,
          'credit' => "0",
          'sts' => "1",
          "type_user" => "5"
        ],
        "creditWithdraw" => $findUserWithdraw->credit_balance,
        "statusRole" => "6",
        "swicth_parent_type_user" => "true",
        "parent_type_user" => $userId,
      ];

      $resultUser =  $this->handleUpdateOrCreate($data, $userId, $userTypeName);
      $resultUser['users']->password = $encryptedMessage;
      $lottoUserConfig = LottoRewardConfig::where('user_id', $userId)->where('use_flag', '1')->get();
      $lottoUserConfigArr = $lottoUserConfig->toArray();
      $datainsert = [];
      foreach ($lottoUserConfigArr as $key => $value) {
        unset($value['id']);
        $value['user_id'] = $resultUser['users']->id;
        $datainsert[] = $value;
      }
      LottoRewardConfig::insert($datainsert);

      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'register user success',
        'result' => $resultUser['users']->toArray()
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiUserCredit()
  {
    header('Content-Type: application/json');
    try {
      // $decodedArray = $this->handleDecodeJWT();
      switch ($_POST['mode']) {
        case 'check-credit':
          $find = Users::where('username', $_POST['username'])->first();
          $result = $find->credit_balance;
          break;
        case 'deposit-credit':
          $findAddCredit = Users::where('username', $_POST['username_deposit_credit'])->first();
          $findWithdrawCredit = Users::where('username', $_POST['username_withdraw_credit'])->first();
          $dataArr = array('data' => [
            'balance_withdraw' => $findWithdrawCredit->credit_balance,
            'balance_deposit' => $findAddCredit->credit_balance,
            'amount_deposit' => $_POST['credit_amount'],
            'userid_withdraw' => $findWithdrawCredit->id,
            'userid_deposit' => $findAddCredit->id,
          ]);
          $this->handleUserCredit($dataArr, $findWithdrawCredit->id);
          $result = 'deposit credit username:' . $_POST['username_deposit_credit'] . ' amount ' . $_POST['credit_amount'] . ' success';
          break;
        case 'withdraw-credit':
          $this->objMangeUser = new ManageCreditController(false);
          $findWithdrawCredit = Users::where('username', $_POST['username_withdraw_credit'])->first();
          $dataArr = array(
            'mode' => 'withdraw',
            'id' => $findWithdrawCredit->id,
            'data' => [
              'balance_deposit' => $findWithdrawCredit->credit_balance,
              'amount_deposit' => $_POST['credit_amount']
            ]
          );
          $this->objMangeUser->handleManagecredit($dataArr, $findWithdrawCredit->id);
          $result = 'withdraw credit username:' . $_POST['username_withdraw_credit'] . ' amount ' . $_POST['credit_amount'] . ' success';
          break;
      }
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $result
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }

  public function apiFinaceHistory()
  {
    header('Content-Type: application/json');
    try {
      // $this->handleDecodeJWT();
      $result = LottoFinanceHistory::where('user_id', $_POST['user_id'])
        ->whereBetween('trans_date', [$_POST['start_date'], $_POST['end_date']])->get();
      echo json_encode([
        'status' => true,
        'status_code' => 200,
        'message' => 'success',
        'result' => $result->toArray()
      ]);
    } catch (\Throwable $th) {
      echo json_encode([
        'status' => false,
        'status_code' => 400,
        'message' => $th->getMessage()
      ]);
    }
  }
}
