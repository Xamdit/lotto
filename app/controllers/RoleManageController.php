<?php
defined('BASEPATH') or exit('No direct script access allowed');

class RoleManageController extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->authLogin();
  }

  public function index()
  {
    $request = empty($this->input->get()) ? [] : $this->input->get();
    $searchCondition = $this->handleSearch02($request);
    $resultSqlArr = $this->handleQuery($searchCondition);
    $this->handlePagination('users_manage', $resultSqlArr['totalRows']);
    $menuAll = Menus::OrderMenu()->get();
    $data = [
      'title' => 'บทบาท และ สิทธิ์การใช้งาน',
      'search' => $searchCondition,
      'dataTable' => $resultSqlArr['resultRows'],
      'dataTableArr' => $resultSqlArr['resultRows']->toArray(),
      'menus' => $menuAll,
      'pagination' => $this->pagination->create_links()
    ];
    $this->viewRender('/pages/role_manage/page_role_permission', $data);
  }

  public function handleQuery($condition)
  {
    extract($condition);
    $result = Role::select('*');
    if (!empty($keyword)) {
      $result = $result->orWhere('name_role', 'like', "$keyword%")
        ->orWhere('description', 'like', "$keyword%");
    }

    if ($statusRole != 0) {
      $result = $result->where('sts', $statusRole);
    }

    $totalRows = $result->count();
    $resultRows = $result->offset($perPage - 1)->limit(10)->get();

    $response = [
      'totalRows' => $totalRows,
      'resultRows' => $resultRows
    ];
    return $response;
  }

  public function updateOrCreate()
  {
    try {
      extract($this->input->post());
      $userId = $this->session->userdata('users')['user_id'];

      if ($roleId == 0) {
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;
        $role = Role::Create($data);
        $this->createMenuPermission($role->id);
        foreach ($menu as $menuId => $value) {
          MenuPermission::where('role_id', $role->id)
            ->where('menu_id', $menuId)
            ->update($value);
        }
      } else {
        Role::find($roleId)->update($data);
        MenuPermission::where('role_id', $roleId)->delete();
        $this->createMenuPermission($roleId);
        foreach ($menu as $menuId => $value) {
          MenuPermission::where('role_id', $roleId)
            ->where('menu_id', $menuId)
            ->update($value);
        }
      }

      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (\Throwable $th) {
      //throw $th;
      dd($th);
      $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'error', 'alert_msg' => 'บันทึกข้อมูลไม่สำเร็จ']);
    }
    return redirect('role_manage');
  }

  public function destory()
  {
    extract($this->input->post());
    $result = Role::find($id);
    $result->sts = 2;
    $result->save();

    $this->session->set_userdata(['alert_show' => true, 'alert_type' => 'success', 'alert_msg' => 'ลบข้อมูลสำเร็จ']);
    return redirect('role_manage');
  }

  public function createMenuPermission($roleId)
  {
    $menuAll = Menus::OrderMenu()->get();
    foreach ($menuAll as $item) {
      $data = [
        'role_id' => $roleId,
        'menu_id' => $item->id,
        'sts' => 0
      ];
      MenuPermission::create($data);
    }
  }
}
