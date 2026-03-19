<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class FinanceHistoryController extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch07_1($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $data = [
      'title' => 'ประวัติ เครดิต',
      'search' => $searchCondition,
      'dataPage' => $resultSqlArr
    ];
    $this->viewRender('/pages/finance_history/page_financehistory', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);
    $start_date = $startDateSql;
    $end_date = $endDateSql;
    $userid = $_SESSION['users']['user_id'];
    $userType = $_SESSION['users']['type_name'];
    // if($userType == 'Company'){
    //     $userIdChildren = getIdChildrenByUserLvArr($userid);
    //     $result = DB::table('tb_finance_history')->select('*')
    //     ->join('tb_users','tb_users.id','=','tb_finance_history.create_user')
    //     ->whereBetween('tb_finance_history.trans_date',[$start_date,$end_date])
    //     ->whereIn('tb_finance_history.user_id',$userIdChildren)
    //     ->get();
    // }else{
    $result = DB::select('SELECT * FROM tb_finance_history LEFT JOIN tb_users ON tb_users.id = tb_finance_history.create_user WHERE tb_finance_history.user_id = :userid AND trans_date BETWEEN :start_date AND :end_date ORDER BY trans_date ASC', ['start_date' => $start_date, 'end_date' => $end_date, 'userid' => $userid]);
    //}
    $response = $result;
    return $response;
  }

  public function apiGetBalance()
  {
    // $balanceDeposit = $this->getBalance('deposit');
    echo '';
  }
}
