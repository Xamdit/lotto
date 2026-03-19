<?php if (!defined('BASEPATH')) {
  exit('No direct script access allowed');
}

use Coolpraz\PhpBlade\PhpBlade;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;


class MY_Controller extends CI_Controller
{

  protected $views = APPPATH . 'views';
  protected $cache = APPPATH . 'cache';
  protected $blade;
  protected $secretKey = 'cd7945b5edf46e83de4ec9c7806d548b';

  public function __construct()
  {
    parent::__construct();
    $this->blade = new PhpBlade($this->views, $this->cache);
    ini_set('max_execution_time', -1);
    ini_set('memory_limit', -1);
    ini_set("pcre.backtrack_limit", "23001337");
    ini_set("pcre.recursion_limit", "23001337");
  }

  public function authLogin()
  {
    if (empty($_SESSION['on_login'])) {
      redirect('login');
    }
  }
  //Load layout
  public function layout()
  {
    // making temlate and send data to view.
    $this->template['header'] = $this->load->view('layouts/header', $this->data, true);
    $this->template['sidebar'] = $this->load->view('/layouts/sidebar_menu', $this->data, true);
    $this->template['content'] = $this->load->view($this->page_content, $this->data, true);
    $this->template['footer'] = $this->load->view('layouts/footer', $this->data, true);
    $this->load->view('layouts/main_layout', $this->template);
  }

  public function viewRender($view_name, $data)
  {
    $data['csrf'] = $this->csrf();
    if (!empty($_SESSION['on_login'])) {
      $data['summary'] = $this->summarywithrole();
    } else {
      $data['summary'] = new stdClass();
    }
    echo $this->blade->view()->make($view_name, $data);
  }
  public function csrf()
  {
    return $csrf = array(
      'name' => $this->security->get_csrf_token_name(),
      'hash' => $this->security->get_csrf_hash(),
    );
  }

  public function handleSearch01($request)
  {
    extract($request);
    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusUser' => empty($statusUser) ? 0 : $statusUser,
      'statusRole' => empty($statusRole) ? 0 : $statusRole,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch02($request)
  {
    extract($request);
    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusRole' => empty($statusRole) ? 0 : $statusRole,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch03($request)
  {
    extract($request);
    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusLottoType' => empty($statusLottoType) ? 1 : $statusLottoType,
      'lottoDate' => empty($lottoDate) ? null : $lottoDate,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch03_1($request)
  {
    extract($request);
    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusLottoType' => empty($statusLottoType) ? null : $statusLottoType,
      'lottoDate' => empty($lottoDate) ? null : $lottoDate,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch09($request)
  {
    extract($request);
    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusLottoType' => empty($statusLottoType) ? 0 : $statusLottoType,
      'lottoDate' => empty($lottoDate) ? 1 : $lottoDate,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearchLottoCalculate($request)
  {
    extract($request);
    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusLottoType' => empty($statusLottoType) ? 'all' : $statusLottoType,
      'lottoDate' => empty($lottoDate) ? date('Y-m-01') : $lottoDate,
      'searchRewradType' => !isset($searchRewradType) ? 1 : $searchRewradType,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch04($request)
  {
    extract($request);

    if (!empty($startDate)) {
      $startDateSql = convertDatePicker($startDate);
    }

    if (!empty($endDate)) {
      $endDateSql = convertDatePicker($endDate);
    }

    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusHistory' => empty($statusHistory) ? 0 : $statusHistory,
      'startDate' => empty($startDate) ? '' : $startDate,
      'endDate' => empty($endDate) ? '' : $endDate,
      'startDateSql' => empty($startDateSql) ? '' : $startDateSql,
      'endDateSql' => empty($endDateSql) ? '' : $endDateSql,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch05($request)
  {
    extract($request);
    $response = [
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch06($request)
  {
    extract($request);

    if (!empty($startDate)) {
      $startDateSql = convertDatePicker($startDate);
    }

    if (!empty($endDate)) {
      $endDateSql = convertDatePicker($endDate);
    }

    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusHistory' => empty($statusHistory) ? 0 : $statusHistory,
      'startDate' => empty($startDate) ? '' : $startDate,
      'endDate' => empty($endDate) ? '' : $endDate,
      'startDateSql' => empty($startDateSql) ? '' : $startDateSql,
      'endDateSql' => empty($endDateSql) ? '' : $endDateSql,
      'status' => empty($status) ? 0 : $status,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handleSearch07($request)
  {
    extract($request);

    if (!empty($startDate)) {
      $startDateSql = convertDatePicker($startDate);
    }

    if (!empty($endDate)) {
      $endDateSql = convertDatePicker($endDate);
    }

    $response = [
      'startDate' => empty($startDate) ? date('d/m/Y H:i', strtotime('now')) : $startDate,
      'endDate' => empty($endDate) ? date('d/m/Y 23:55', strtotime('now')) : $endDate,
      'startDateSql' => empty($startDateSql) ? date('Y-m-d H:i:s', strtotime('now')) : $startDateSql,
      'endDateSql' => empty($endDateSql) ? date('Y-m-d 23:55:00', strtotime('now')) : $endDateSql,
    ];
    return $response;
  }

  public function handleSearch07_1($request)
  {
    extract($request);

    if (!empty($startDate)) {
      $startDateSql = convertDateTHSqlNoTime($startDate);
    }

    if (!empty($endDate)) {
      $endDateSql = convertDateTHSqlNoTime($endDate);
    }

    $response = [
      'startDate' => empty($startDate) ? date('d/m/Y', strtotime('now')) : $startDate,
      'endDate' => empty($endDate) ? date('d/m/Y', strtotime('now')) : $endDate,
      'startDateSql' => empty($startDateSql) ? date('Y-m-d H:i:s', strtotime('now')) : date('Y-m-d H:i:s', strtotime($startDateSql)),
      'endDateSql' => empty($endDateSql) ? date('Y-m-d 23:59:00', strtotime('now')) : date('Y-m-d 23:59:00', strtotime($endDateSql)),
    ];
    return $response;
  }

  public function handleSearch08($request)
  {
    extract($request);

    if (!empty($startDate)) {
      $startDateSql = convertDatePicker($startDate);
    }

    if (!empty($endDate)) {
      $endDateSql = convertDatePicker($endDate);
    }

    $response = [
      'keyword' => empty($keyword) ? '' : $keyword,
      'statusDeposit' => empty($statusDeposit) ? 'all' : $statusDeposit,
      'startDate' => empty($startDate) ? '' : $startDate,
      'endDate' => empty($endDate) ? '' : $endDate,
      'startDateSql' => empty($startDateSql) ? '' : $startDateSql,
      'endDateSql' => empty($endDateSql) ? '' : $endDateSql,
      'status' => empty($status) ? 0 : $status,
      'perPage' => empty($per_page) ? 1 : $per_page,
    ];
    return $response;
  }

  public function handlePagination($route, $totalRows)
  {
    $this->load->library('pagination');
    $config['base_url'] = base_url("{$route}");
    $config['page_query_string'] = TRUE;
    $config['reuse_query_string'] = TRUE;
    $config['first_link'] = 'หน้าแรก';
    $config['last_link'] = 'หน้าสุดท้าย';
    $config['total_rows'] = $totalRows;
    $config['per_page'] = 10;
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active" aria-current="page"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);
  }

  public function genRefId()
  {
    $length = 5;
    $char = 0;
    $type = 'd';
    $format = "%{$char}{$length}{$type}"; // or "$010d";
    $count = Users::count();
    $newFormat = sprintf($format, $count + 1);
    return "AG_$newFormat";
  }

  public function setNotifyUserByRole($actionId, $notifyDetail)
  {
    /* ========== Notify user ========== */
    $listNotifyUser = RoleUser::whereIn('role_id', [1])->get();
    foreach ($listNotifyUser as $value) {
      NotifyUsers::create([
        'user_id' => $value->user_id,
        'action_id' => $actionId,
        'notify_detail' => $notifyDetail,
        'sts' => 2
      ]);
    }
    /* ========== Notify user ========== */
  }

  public function lineNotifyMessage($message, $token)
  {
    $queryData = array('message' => $message);
    $queryData = http_build_query($queryData, '', '&');
    $headerOptions = array(
      'http' => array(
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n"
          . "Authorization: Bearer " . $token . "\r\n"
          . "Content-Length: " . strlen($queryData) . "\r\n",
        'content' => $queryData
      ),
    );
    $context = stream_context_create($headerOptions);
    $result = file_get_contents('https://notify-api.line.me/api/notify', FALSE, $context);
    $res = json_decode($result);
    return $res;
  }

  public function summarywithrole()
  {
    $this->load->library('summaryusers');
    $user = (object)$this->session->userdata('users');
    $user_data = $this->summaryusers->getdata($user);
    $data = (object)[
      'users' => $user,
      'used' => $user_data->used,
      'remain' => $user_data->remain,
      'wl' => $user_data->wl,
    ];
    return $data;
  }

  public function getDataDiscountSetting($userId)
  {
    $resLottoGroup = LottoGroup::get();
    $resLottoTypeGroupBy = LottoType::groupBy('reward_group_id')->get();
    $resLottoRateSet = LottoListSet::Active()->get();
    $resLottoReward = LottoRewardType::where('reward_group_id', '1')->get();
    $resLottoConfigGroup = LottoRewardConfig::where('tb_lotto_reward_config.user_id', $userId)
      ->join('tb_lotto_type', 'tb_lotto_type.id', '=', 'tb_lotto_reward_config.lotto_type')
      ->join('tb_lotto_rate_set', 'tb_lotto_rate_set.id', '=', 'tb_lotto_reward_config.rate_set_id')
      ->join('tb_lotto_group', 'tb_lotto_group.lotto_group_id', '=', 'tb_lotto_type.lotto_group_id')
      ->groupBy('tb_lotto_type.reward_group_id')
      ->groupBy('tb_lotto_rate_set.rate_order')
      ->orderBy('tb_lotto_type.lotto_group_id')
      ->get();

    $resListLottoGroup = [];
    foreach ($resLottoConfigGroup as $key => $value) {
      $resLottoConfigListGroup = LottoRewardConfig::where('tb_lotto_reward_config.user_id', $userId)
        ->where('tb_lotto_reward_config.rate_set_id', $value->rate_set_id)
        ->join('tb_lotto_type', 'tb_lotto_type.id', '=', 'tb_lotto_reward_config.lotto_type')
        ->join('tb_lotto_group', 'tb_lotto_group.lotto_group_id', '=', 'tb_lotto_type.lotto_group_id')
        ->groupBy('tb_lotto_reward_config.lotto_reward_type')
        ->get();
      $resListLottoGroup[] = [
        'lottoGroup' => $value->toArray(),
        'lottoList' => $resLottoConfigListGroup->toArray()
      ];
    }

    $resLottoPlayMinMax = LottoRewardConfig::where('tb_lotto_reward_config.user_id', $userId)
      ->join('tb_lotto_type', 'tb_lotto_type.id', '=', 'tb_lotto_reward_config.lotto_type')
      ->join('tb_lotto_group', 'tb_lotto_group.lotto_group_id', '=', 'tb_lotto_type.lotto_group_id')
      ->join('tb_lotto_reward_type', 'tb_lotto_reward_type.id', '=', 'tb_lotto_reward_config.lotto_reward_type')
      ->groupBy('tb_lotto_reward_config.lotto_reward_type')
      ->groupBy('tb_lotto_type.reward_group_id')
      ->get();

    return [
      'dataLottoTypeGroup' => $resLottoTypeGroupBy,
      'dataLottoGroup' => $resLottoGroup,
      'dataLottoRateSet' => $resLottoRateSet,
      'dataLottoReward' => $resLottoReward,
      'dataLottoConfigGroup' => $resLottoConfigGroup,
      'dataListLottoGroup' => $resListLottoGroup,
      'dataLottoPlayMinMax' => $resLottoPlayMinMax
    ];
  }

  public function updateDiscountSetting($request, $userId)
  {
    extract($request);
    LottoRewardConfig::where('tb_lotto_reward_config.user_id', $userId)
      ->update(['use_flag' => 0]);
    if (count($checkboxRate) > 0) {
      foreach ($checkboxRate as $key => $value) {
        $groupIdArr = explode('_', $value);
        LottoRewardConfig::where('tb_lotto_reward_config.user_id', $userId)
          ->join('tb_lotto_type', 'tb_lotto_type.id', '=', 'tb_lotto_reward_config.lotto_type')
          ->join('tb_lotto_rate_set', 'tb_lotto_rate_set.id', '=', 'tb_lotto_reward_config.rate_set_id')
          ->where('tb_lotto_type.lotto_group_id', $groupIdArr[2])
          ->where('tb_lotto_rate_set.rate_order', $groupIdArr[1])
          ->update(['use_flag' => 1]);
      }
    }

    if (count($playLotto) > 0) {
      foreach ($playLotto as $key => $value) {
        foreach ($value['play_min'] as $key2 => $value2) {
          $playMax = $value['play_max'][$key2];
          $playLimit = $value['limit_number'][$key2];
          LottoRewardConfig::where('tb_lotto_reward_config.user_id', $userId)
            ->join('tb_lotto_type', 'tb_lotto_type.id', '=', 'tb_lotto_reward_config.lotto_type')
            ->where('tb_lotto_type.reward_group_id', $key)
            ->where('tb_lotto_reward_config.lotto_reward_type', $key2)
            ->update(['play_min' => $value2, 'play_max' => $playMax, 'limit_number' => $playLimit]);
        }
      }
    }
  }

  public function handleDecodeJWT()
  {
    $authHeader = $_SERVER["HTTP_AUTHORIZATION"] ?? null;
    if (empty($authHeader)) {
      return [];
    }

    $jwtParts = explode(' ', $authHeader);
    $jwt = $jwtParts[1] ?? null;

    if (empty($jwt)) {
      return [];
    }

    try {
      $key = $this->secretKey;
      $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
      return (array) $decoded;
    } catch (\Exception $e) {
      return [];
    }
  }
}
