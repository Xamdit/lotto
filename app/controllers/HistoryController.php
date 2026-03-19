<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class HistoryController extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
  }

  public function index()
  {

    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch04($request);
    $dataContent = $this->handleQuery($searchCondition);
    $this->handlePagination('history', $dataContent['totalRows']);

    $data = [
      'title' => 'ข้อมูลประวัติต่างๆ',
      'data' => $dataContent['resultRows'],
      'search' => $searchCondition,
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/history/page_history', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);
    $result = UserHistory::select(
      'tb_users_history.*',
      'tb_users.username',
      'tb_users.firstname',
      'tb_users.lastname',
      DB::raw('DATE_FORMAT(tb_users_history.created_at,"%Y-%m-%d") as date_history')
    )
      ->join('tb_users', 'tb_users_history.user_id', '=', 'tb_users.id')
      ->groupBy('tb_users_history.user_id')
      ->groupBy('date_history')
      ->orderBy('created_at', 'desc');

    if (!empty($keyword)) {
      $result = $result->orWhere('tb_users.username', 'like', "$keyword%")
        ->orWhere('tb_users.firstname', 'like', "$keyword%")
        ->orWhere('tb_users.lastname', 'like', "$keyword%")
        ->orWhere('tb_users_history.history_activity', 'like', "$keyword%");
    }

    if (!empty($statusHistory) && $statusHistory != 0) {
      $result = $result->where('tb_users_history.action_id', $statusHistory);
    }

    if (!empty($startDateSql) && !empty($endDateSql)) {
      $result = $result->whereBetween('tb_users_history.created_at', [$startDateSql, $endDateSql]);
    }

    $totalRows = $result->get()->count();
    $resultRows = $result->offset($perPage - 1)->limit(10)->get();

    $response = [
      'totalRows' => $totalRows,
      'resultRows' => $resultRows
    ];
    return $response;
  }
}
