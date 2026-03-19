<?php

use Firebase\JWT\JWT;

class LoginController extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->config('email');
  }

  public function index()
  {
    $csrf = $this->csrf();
    // print_r($csrf);die;
    $tokenArr = $this->getTokenRemember();
    clearSession();
    $data = [
      'title' => 'login lotto',
      'head_title' => 'เข้าสู่ระบบ',
      'csrf' => $csrf,
      'token' => $tokenArr['token'],
      'username' => $tokenArr['username'],
      'password' => $tokenArr['password'],
    ];
    $this->viewRender('/pages/login/page_login', $data);
  }

  public function csrf()
  {
    return $csrf = array(
      'name' => $this->security->get_csrf_token_name(),
      'hash' => $this->security->get_csrf_hash(),
    );
  }

  public function setTokenRemember()
  {
    $ipClient = getIPAddress();
    $resUserMem = UsersRememberMe::where('ip_client', $ipClient)
      ->where('token_is_expriy', 0)
      ->first();
    if ($resUserMem) {
      $resUserMem->token_is_expriy = 1;
      $resUserMem->save();
    }
  }

  public function getTokenRemember()
  {
    $response = [
      'username' => '',
      'password' => '',
      'token' => ''
    ];
    $ipClient = getIPAddress();
    $resUserMem = UsersRememberMe::where('ip_client', $ipClient)
      ->where('token_is_expriy', 0)
      ->first();

    if ($resUserMem) {
      $deCrypt = $this->encryption->decrypt($resUserMem->token);
      $strToken = explode('&', $deCrypt);
      // dd($strToken, strtotime("now"));
      if (strtotime("now") > $strToken[0]) {

        $response['username'] = $resUserMem->user->username;
        $response['password'] = 'xxxxxxxx';
        $response['token'] = $resUserMem->token;
        return $response;
      } else {
        $resUserMem->token_is_expriy = 1;
        $resUserMem->save();
        return $response;
      }
    } else {
      return $response;
    }
  }
  /*
     *---------------------------------------------------------------
     * WORKFLOW Ref.flowsystem/Login-Diagram.drawio
     *---------------------------------------------------------------
     */
  public function store()
  {
    extract($this->input->post());
    $remember = !empty($remember) && $remember == 'remember' ? true : false;

    if ($remember && !empty($token)) {
      $userTokenArr = $this->handleRememberCheck($token);
      $usernameToken = $userTokenArr['username'];
      $passwordToken = $userTokenArr['password'];

      if ($username != $usernameToken || $password != 'xxxxxxxx') {
        $this->handleLogin(true, true, $username, $password);
      } else {
        $this->handleLogin(false, false, $usernameToken, $passwordToken);
      }
    } else if ($remember && empty($token)) {
      $this->handleLogin(true, true, $username, $password);
    } else {
      $this->handleLogin(false, false, $username, $password);
    }
  }

  /*
     *---------------------------------------------------------------
     * WORKFLOW FUNC CHECKAUTH
     *---------------------------------------------------------------
     * step 1 เช็ค username and password กับ table users ว่าตรงกันหรือไม่
     * step 2 ถ้า step1 user and pass ตรงกัน
     * step 2.1 ถ้า isRemember = จริง ? encrypt username + เวลาปัจจุบัน + ip client บันทึก table remember_me : ''
     * step 3 ถ้า step1 user and pass ไม่ตรงกัน alert('ไม่สามารถเข้าสู่ระบบได้')
     */
  public function checkAuth($username, $password)
  {
    $resultArr = ['result' => '', 'status' => false];
    $cipherPassword = $this->encryption->encrypt($password);
    $resultUser = Users::where('username', $username)
      ->first();
    if ($resultUser) {
      $decryptPassword = $this->encryption->decrypt($cipherPassword);
      $decryptPasswordDb = $this->encryption->decrypt($resultUser->password_digest);
      $resultArr['result'] = $resultUser;
      if ($decryptPassword == $decryptPasswordDb) {
        $resultArr['status'] = true;
        $resultRoleUser =  RoleUser::where('user_id', $resultUser->id)->first();
        $dataUser = [
          'user_id' => empty($resultUser->mapping_user_id) ? $resultUser->id : $resultUser->mapping_user_id,
          'mapping_user_id' => $resultUser->mapping_user_id,
          'origin_user_id' => $resultUser->id,
          'username' => $resultUser->username,
          'firstname' => $resultUser->firstname,
          'lastname' => $resultUser->lastname,
          'fullname' => $resultUser->firstname . ' ' . $resultUser->lastname,
          'role' => ($resultRoleUser->role_id == 1) ? 'admin' : 'agency',
          'type_user' => $resultUser->type_user,
          'type_name' => $resultUser->typeUser->type_name,
          'level_priority' => $resultUser->typeUser->level_priority,
          'credit' => $resultUser->credit
        ];
        $this->session->set_userdata('users', $dataUser);

        $this->session->set_userdata('id', $resultUser->id); //add 051264

        $this->session->set_userdata('on_login', strtotime('now'));
        return $resultArr;
      } else {
        $resultArr['status'] = false;
        return $resultArr;
      }
    } else {
      $resultArr['status'] = false;
      return $resultArr;
    }
  }

  public function checkAuthApi($username, $password)
  {
    $resultArr = ['result' => '', 'status' => false];
    $cipherPassword = $this->encryption->encrypt($password);
    $resultUser = Users::where('username', $username)
      ->first();

    if ($resultUser) {
      $decryptPassword = $this->encryption->decrypt($cipherPassword);
      $decryptPasswordDb = $this->encryption->decrypt($resultUser->password_digest);

      if ($decryptPassword == $decryptPasswordDb) {
        $resultArr['status'] = true;
        $resultArr['result'] = $resultUser;
        return $resultArr;
      } else {
        $resultArr['status'] = false;
        return $resultArr;
      }
    } else {
      $resultArr['status'] = false;
      return $resultArr;
    }
  }

  public function handleLogin($isRemember = false, $rememberCreate = false, $username, $password)
  {
    $resultAuth = $this->checkAuth($username, $password);
    if ($resultAuth['status']) {

      if ($isRemember && $rememberCreate) {
        $this->setTokenRemember();
        $ipClient = getIPAddress();
        $strToken = $username . '&' . strtotime("+7 day") . '&' . $ipClient;
        $cipherStrToken = $this->encryption->encrypt($strToken);
        $dataContent = [
          'user_id' => $resultAuth['result']->id,
          'token' => $cipherStrToken,
          'token_is_expriy' => 0,
          'ip_client' => $ipClient
        ];
        UsersRememberMe::create($dataContent);
      }
      /*======== Save History =========*/
      UserHistory::create([
        'user_id' => $resultAuth['result']->id,
        'action_id' => 1,
        'history_activity' => 'Username ' . $username . ' login เข้าใช้งาน',
        'sts' => 1
      ]);
      /*======== Save History =========*/
      $this->session->set_userdata('alert_login', '');
      $menuArr = $this->genMenu($resultAuth['result']->id);
      redirect($this->findUrlFromMenuLv1($menuArr), 'refresh');
    } else {
      $this->session->set_userdata('alert_login', 'ขออภัย ไม่สามารถเข้าสู่ระบบได้');
      redirect('login');
    }
  }

  public function findUrlFromMenuLv1($menuArr)
  {
    foreach ($menuArr['menus']['menuLv1'] as $key => $value) {
      if ($value['permission']['sts'] == 1) {
        if ($value['menu']['path_menu'] == '#') {
          return $this->loopFindPathMenu($menuArr, $value['menu']['id']);
        } else {
          return $value['menu']['path_menu'];
        }
      }
    }
  }

  public function loopFindPathMenu($menuArr, $parentId)
  {
    foreach ($menuArr['menus']['menuLv2'] as $key => $value) {
      if ($value['permission']['sts'] == 1 && $value['menu']['parent_lv1'] == $parentId) {
        return $value['menu']['path_menu'];
      }
    }
  }

  public function handleRememberCheck($token)
  {
    $resContent = [
      'username' => '',
      'password' => ''
    ];

    $resultDecrypt = $this->encryption->decrypt($token);
    $strTokenArr = explode('&', $resultDecrypt);
    $resUserMem = UsersRememberMe::where('token', $token)
      ->where('ip_client', $strTokenArr[2])
      ->first();

    if ($resUserMem) {
      $resultPassDecrypt = $this->encryption->decrypt($resUserMem->user->password_digest);
      $resContent['username'] = $resUserMem->user->username;
      $resContent['password'] = $resultPassDecrypt;
      return $resContent;
    }

    return $resContent;
  }

  private function genMenu($userId)
  {
    $resultRoleUser =  RoleUser::where('user_id', $userId)->first();
    if ($resultRoleUser) {
      $menus = MenuPermission::where('role_id', $resultRoleUser->role_id)->with('menu')->get();
      $menuArr = $menus->toArray();

      $menuLv1 = [];
      $menuLv2 = [];
      $menuLv3 = [];
      $menuLv4 = [];

      foreach ($menuArr as $key => $value) {
        $arrCustom = [
          'permission' => $value,
          'menu' => $value['menu'],
        ];
        if ($value['menu']['lv_menu'] == 'lv1') {
          $menuLv1[] = $arrCustom;
        }

        if ($value['menu']['lv_menu'] == 'lv2') {
          $menuLv2[] = $arrCustom;
        }

        if ($value['menu']['lv_menu'] == 'lv3') {
          $menuLv3[] = $arrCustom;
        }

        if ($value['menu']['lv_menu'] == 'lv4') {
          $menuLv4[] = $arrCustom;
        }
      }

      $menuAll = [
        'menus' => [
          'menuLv1' => $menuLv1,
          'menuLv2' => $menuLv2,
          'menuLv3' => $menuLv3,
          'menuLv4' => $menuLv4
        ]
      ];
      $this->session->set_userdata('menus', $menuAll);
      return $menuAll;
    } else {
      return [];
    }
  }

  public function apiGenMenus()
  {
    header('Content-Type: application/json');
    echo json_encode($_SESSION['menus']);
  }

  public function forgotPassword()
  {

    extract($this->input->post());
    try {

      $resultUser = Users::where('username', $usernameReset)->first();
      $ci = get_instance(); // CI_Loader instance
      $config = $ci->load->config('email');
      if ($resultUser) {
        if ($resultUser->email == $email) {
          $text = 'id_' . $resultUser->id;
          $cipheruser = $this->encryption->encrypt($text);
          $ref = base_url() . 'reset-password?ref=' . $cipheruser;
          $this->load->library('email');
          $this->email->from($ci->config->item('smtp_user'), 'UncleAll');
          $this->email->to($email);
          $this->email->subject('Reset Password');
          $this->email->message('Reset password to link : ' . $ref);
          $this->email->send();
          $this->session->set_userdata('alert_login', 'ระบบได้ส่ง link reset ไปยัง email ของท่านเรียบร้อยแล้ว');
        } else {
          $this->session->set_userdata('alert_login', 'ขออภัย email ไม่ถูกต้อง');
        }
      } else {
        $this->session->set_userdata('alert_login', 'ขออภัย email ไม่ถูกต้อง');
      }
    } catch (\Throwable $th) {
      $this->session->set_userdata('alert_login', 'ขออภัย email ไม่ถูกต้อง');
    }

    redirect('login');
  }



  public function resetPassword()
  {
    try {
      extract($this->input->get());
      $csrf = $this->csrf();
      clearSession();
      $data = [
        'title' => 'reset password',
        'head_title' => 'reset password',
        'csrf' => $csrf,
        'token' => $ref,
      ];
      $this->viewRender('/pages/login/page_reset_password', $data);
    } catch (\Throwable $th) {
      //throw $th;
      $this->session->set_userdata('alert_login', 'ขออภัยระบบขัดข้อง');
      redirect('login');
    }
  }

  public function renewPassword()
  {
    extract($this->input->post());
    $replaceStr = $string = str_replace(' ', '+', $ref);
    $resetDecrypt = $this->encryption->decrypt($replaceStr);
    $resetEncrypt =  $this->encryption->encrypt($renewPassword);
    $idUserArr = explode('_', $resetDecrypt);
    $resultUser =  Users::find($idUserArr[1])->update(['password_digest' => $resetEncrypt]);
    UsersRememberMe::where('user_id', $idUserArr[1])->update(['token_is_expriy' => 1]);
    $this->session->set_userdata('alert_login', 'ระบบได้ reset password สำเร็จ');
    redirect('login');
  }

  public function logoutAdmin()
  {
    if ($this->session->users['user_id']) {
      /*======== Save History =========*/
      UserHistory::create([
        'user_id' => $this->session->users['user_id'],
        'action_id' => 2,
        'history_activity' => 'Username ' . $this->session->users['username'] . ' logout เข้าใช้งาน',
        'sts' => 1
      ]);
      /*======== Save History =========*/
    }

    clearSession();

    return redirect('login');
  }

  public function apiAuthication()
  {
    try {
      header('Content-Type: application/json');
      extract($this->input->post());
      $encryptionMethod = "AES-256-CBC";
      $secret = $this->secretKey;  //must be 32 char length
      $iv = substr($secret, 0, 16);
      $decryptedMessage = openssl_decrypt($password, $encryptionMethod, $secret, 0, $iv);
      $resultLogin = $this->checkAuthApi($username, $decryptedMessage);
      if ($resultLogin['status']) {

        $payload = [
          'id' => $resultLogin['result']->id,
          'name' => $username,
          'type' => $resultLogin['result']->type_user,
          'type_name' => $resultLogin['result']->typeUser->type_name,
          'exp' => strtotime("+2 hours"),
          'iat' => strtotime("now"),
        ];

        $jwt = JWT::encode($payload, $secret, 'HS256');
        echo json_encode([
          'status_login' => true,
          'message' => 'authentication success',
          'token' => $jwt
        ]);
      } else {
        echo json_encode([
          'status_login' => false,
          'message' => 'authentication faild',
          'token' => null,
          'check' => $resultLogin
        ]);
      }
    } catch (\Throwable $th) {
      echo json_encode([
        'status_login' => false,
        'message' =>  $th->getMessage(),
        'token' => null
      ]);
    }
  }

  public function genKeyAec()
  {
    header('Content-Type: application/json');
    extract($this->input->post());

    $encryptionMethod = "AES-256-CBC";
    $secret = $this->secretKey;  //must be 32 char length
    $iv = substr($secret, 0, 16);
    $encryptedMessage = openssl_encrypt($password, $encryptionMethod, $secret, 0, $iv);
    echo json_encode([
      'message' => $encryptedMessage,
    ]);
  }
}
