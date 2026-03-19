<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DashbroadController extends MY_Controller
{

  protected $title = 'แพ้/ชนะสุทธิ';
  protected $urlApiGetBalance = 'api/getbalance2';
  protected $urlApiGetDeatilBalance = 'api/get-detail-balance';
  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
    $this->load->library('calculratelottoall');
    $this->objDB = new ViewNumberResult;
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $userId = empty($request['userId']) ? $_SESSION['users']['user_id'] : (int)$request['userId'];
    $userType = getUserLevelByUserId($userId);
    $searchCondition = $this->handleSearch07_1($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $resUserIdArr = getIdChildrenByUserLvArr($userId);
    $resLottoConfig = LottoRewardConfig::select('tb_lotto_type.*')
      ->join('tb_lotto_type', 'tb_lotto_reward_config.lotto_type', '=', 'tb_lotto_type.id')
      ->whereIn('tb_lotto_reward_config.user_id', $resUserIdArr)
      ->groupBy('tb_lotto_reward_config.lotto_type')
      ->get();

    $data = [
      'title' => $this->title,
      'urlApiGetBalance' => $this->urlApiGetBalance,
      'urlApiGetDetailBalance' => $this->urlApiGetDeatilBalance,
      'search' => $searchCondition,
      'dataPage' => $resultSqlArr,
      'lottoType' => $resLottoConfig,
      'userIdLotto' => $userId,
      'userType' => $userType,
      'lottoTypeId' => empty($request['lottoTypeId']) ? 0 : $request['lottoTypeId'],
      'dataTable' => []
    ];


    $this->viewRender('/pages/dashbroad/page_dashbroad', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);

    $response = [
      'response' => '',
    ];

    return $response;
  }

  public function apiGetBalance()
  {
    $response = $this->calculratelottoall->calDashbroad2($this->input->post());
    echo json_encode($response);
  }

  public function apiGetBalance2()
  {
    $response = $this->calculratelottoall->calDashbroad3($this->input->post(), $this->objDB);
    echo json_encode($response);
  }

  public function apiGetDetailBalance()
  {
    $response = $this->calculratelottoall->calDashbroadDetail($this->input->post(), $this->objDB);
    echo json_encode($response);
  }
}
