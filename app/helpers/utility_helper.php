<?php

use Illuminate\Database\Capsule\Manager as DB;
function asset_url($path){
	return "//".explode("//",base_url())[1]."assets/{$path}" ;
 }
 
 function url($path){
	return "//".explode("//",base_url())[1]."{$path}";
 }

function get_client_ip() {
   $ipaddress = '';
   if (isset($_SERVER['HTTP_CLIENT_IP']))
       $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
   else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
       $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
   else if(isset($_SERVER['HTTP_X_FORWARDED']))
       $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
   else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
       $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
   else if(isset($_SERVER['HTTP_FORWARDED']))
       $ipaddress = $_SERVER['HTTP_FORWARDED'];
   else if(isset($_SERVER['REMOTE_ADDR']))
       $ipaddress = $_SERVER['REMOTE_ADDR'];
   else
       $ipaddress = 'UNKNOWN';
   return $ipaddress;
}

function getIPAddress() {  
   //whether ip is from the share internet  
    if(!empty($_SERVER['HTTP_CLIENT_IP'])) {  
               $ip = $_SERVER['HTTP_CLIENT_IP'];  
       }  
   //whether ip is from the proxy  
   elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {  
               $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];  
    }  
//whether ip is from the remote address  
   else{  
            $ip = $_SERVER['REMOTE_ADDR'];  
    }  
    return $ip;  
}  

function clearSession(){
    unset(
        $_SESSION['users'],
        $_SESSION['menus'],
        $_SESSION['on_login']
    );
   
}

function statusRole(){
    return Role::all();
}

function statusConvert($index){
    switch ($index) {
        case '1':
            return '<span class="badge bg-success">ใข้งาน</span>';
            break;
        case '2':
            return '<span class="badge bg-danger">ระงับ</span>';
            break;
        case '3':
            return '<span class="badge bg-warning">รออนุมัติ</span>';
            break;
        default:
            return '<span class="badge bg-warning">รอดำเนินการ</span>';
            break;
    }
}

function statusFlag($index){
    switch ($index) {
        case '2':
            return '<span class="badge bg-success">ตรวจสอบแล้ว</span>';
            break;
        default:
            return '<span class="badge bg-warning">รอตรวจสอบ</span>';
            break;
    }
}

function statusWinnerFlag($index){
    switch ($index) {
        case '1':
            return '<span class="badge bg-success">ถูกรางวัล</span>';
            break;
        default:
            return '<span class="badge bg-secondary">ไม่ถูกรางวัล</span>';
            break;
    }
}

function statusTypeUser($index){
    switch ($index) {
        case '1':
            return '<span class="badge bg-primary">Company</span>';
            break;
        case '2':
            return '<span class="badge bg-success">Senior</span>';
            break;
        case '3':
            return '<span class="badge bg-info">Master</span>';
            break;
        case '4':
            return '<span class="badge bg-warning">Agent</span>';
            break;
        default:
            return '<span class="badge bg-warning">User</span>';
            break;
    }
}

function statusConvertMember($index){
    switch ($index) {
        case '2':
            return '<span class="badge bg-success">ใข้งาน</span>';
            break;
        case '1':
            return '<span class="badge bg-danger">ระงับ</span>';
            break;
        case '3':
            return '<span class="badge bg-warning">รออนุมัติ</span>';
            break;
        default:
            return '<span class="badge bg-warning">รอดำเนินการ</span>';
            break;
    }
}

function statusDeposit($index){

    switch ($index) {
        case '1':
            return '<span class="badge bg-success">สำเร็จ</span>';
            break;
        case '0':
            return '<span class="badge bg-danger">ไม่สำเร็จ</span>';
            break;
        default:
            return '<span class="badge bg-warning">รอดำเนินการ</span>';
            break;
    }

}

function statusNotify($index){

    switch ($index) {
        case '1':
            return '<span class="badge bg-secondary">อ่านแล้ว</span>';
            break;
        default:
        return '<span class="badge bg-warning">ยังไม่ได้อ่าน</span>';
            break;
    }

}

function convertToSpanLottoResult($type){
    switch ($type) {
        case '0':
            return '<span class="badge bg-success">กรอกเอง</span>';
            break;
        default:
        return '<span class="badge bg-primary">คำนวณออกเอง</span>';
            break;
    }
}

function statusConvertStr($index){

    switch ($index) {
        case '1':
            return 'ใข้งาน';
            break;
        default:
        return 'ระงับ';
            break;
    }

}

function DateThai($strDate)
{
    $strYear = date("Y",strtotime($strDate))+543;
    $strMonth= date("n",strtotime($strDate));
    $strDay= date("j",strtotime($strDate));
    $strHour= date("H",strtotime($strDate));
    $strMinute= date("i",strtotime($strDate));
    $strSeconds= date("s",strtotime($strDate));
    $strMonthCut = Array("","ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.","พ.ย.","ธ.ค.");
    $strMonthThai=$strMonthCut[$strMonth];
    return "$strDay $strMonthThai $strYear, $strHour:$strMinute น.";
}

function callDateDiff($dateStart){
   $dateNow = date("Y-m-d H:m:s");
   return DateDiff($dateStart,$dateNow);
}

function DateDiff($strDate1,$strDate2)
{
    $time = (strtotime($strDate2) - strtotime($strDate1))/  ( 60 * 60 * 24 );  // 1 day = 60*60*24
    return round($time);
}

function TimeDiff($strTime1,$strTime2)
{
    return (strtotime($strTime2) - strtotime($strTime1))/  ( 60 * 60 ); // 1 Hour =  60*60
}

function DateTimeDiff($strDateTime1,$strDateTime2)
{
    return (strtotime($strDateTime2) - strtotime($strDateTime1))/  ( 60 * 60 ); // 1 Hour =  60*60
}

function convertDatePicker($date){
    $dateSubStr = explode(' ',$date);
    $dateArr = explode('/', $dateSubStr[0]);
    $time = $dateSubStr[1].':00';
    $dateConvert = $dateArr[2].'-'.$dateArr[1].'-'.$dateArr[0].' '.$time;
    
    return date('Y-m-d H:i:s',strtotime($dateConvert));
}

function convertDateTHSqlNoTime($date){
    $dateSubStr = explode(' ',$date);
    $dateArr = explode('/', $dateSubStr[0]);
    $dateConvert = $dateArr[2].'-'.$dateArr[1].'-'.$dateArr[0];
    return date('Y-m-d',strtotime($dateConvert));
}


function convertDateSqlNoTime($date){
    return date('Y-m-d',strtotime($date));
}

function convertDateThaiTime($date){
    return date('d/m/Y H:i',strtotime($date));
}

function convertDateThaiTime2($date){
    if(empty($date)){
       return '-';
    }else{
       return date('d/m/Y H:i',strtotime($date));
    }
}

function convertDateThaiNoTime2($date){
    return date('d/m/Y',strtotime($date));
}

function listAgency(){
    $result = Users::active()->get();
     return $result;
}

function getRefIdById($id){
    $result = Users::active()->find($id);
    if($result){
    return $result->ref_id;
    }else{
        return '-';
    }
}

function getFirstNameById($id){
    $result = Users::active()->find($id);
    if($result){
    return $result->username;
    }else{
        return '-';
    }
}

function countUserRoleById($roleId){
    return RoleUser::where('role_id',$roleId)->count();
}

function emptyConvert($str){
    if(empty($str)){
      return '';
    }else{
      return $str;
    }
}


function listHistoryName(){
    return UserHistoryAction::active()->get();
}

function getContentHistory($userId,$date){
    return UserHistory::where('user_id',$userId)
    ->whereDate('created_at', convertDateSqlNoTime($date->getTimestamp()))->get();
}

function listUsers(){
    return Users::all();
}

function listUserRefer($id){
    return Users::where('user_id_agency',$id)->get();
}

function getNotifyUnReadByUser($userId){
    
    $result = NotifyUsers::where('user_id',$userId)
                         ->where('status',2)
                         ->orderBy('created_at','desc');

    $result = $result->get();
    $response = [
    'countNotifyUnRead'=>$result->count(),
    'listNotify'=>$result
    ];
    return $response;
}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

function getProfileById($userId){
    return Users::find($userId);
}

function getUsernameById($userId){
    $result = Users::find($userId);
    if(empty($result)){
        return '-';
    }else{
        return $result->username;
    }
}

function getMenuByRole($roleId){
    return Menus::leftJoin('tb_menu_permission',
            function ($join) use($roleId) {
                $join->on('tb_menu.id','tb_menu_permission.menu_id')
                ->where('tb_menu_permission.role_id',$roleId);
            })
            ->OrderMenu()
            ->get();
}

function getBalanceByUserId($userId){
    $result = Users::find($userId);
    return $result->credit_balance;
}

function listUsersType(){
    return UsersType::Active()->get();
}

function listLottoType($group=0){
    if($group == 0){
        $result = LottoType::get();
    }else{
        $result = LottoType::where('reward_group_id',$group)->get();
    }
    
    return $result;
}

function listLottoDate(){
    return LottoDate::Active()->get();
}

function listLottoRewardType($lottoGroupId = 1){
    return LottoRewardType::where('reward_group_id',$lottoGroupId)->get();
}

function getRoleUserByUserId($userId){
    $result = RoleUser::where('user_id',$userId)->first();
    return  Role::find($result->role_id)->name_role;
}

function countChildrenUserLv($parentId){
return UsersLevel::where('user_id_parent',$parentId)->count();
}

function getUserByParentId($parentId){
    return UsersLevel::where('user_id_parent',$parentId)->with('UserId')->get();
    }

function getIdChildrenByUserLvArr($userId){
    $resFind = Users::find($userId);
    $typeUser = $resFind->typeUser->type_name;
    switch ($typeUser) {
        case 'Company':
            $resUserLv = UsersLevel::where('user_id_company',$userId)->get();
        break;
        case 'Senior':
            $resUserLv = UsersLevel::where('user_id_master',$userId)->get();
        break;
        case 'Master':
            $resUserLv = UsersLevel::where('user_id_agent',$userId)->get();
        break;
        
        default:
        $resUserLv = UsersLevel::where('user_id_subagent',$userId)->get();
            break;
    }
    $userIdIndexArr = [];
    foreach ($resUserLv as $value) {
        $userIdIndexArr[] = $value->user_id;
    }
    return $userIdIndexArr;
    
    }

function countLottoWinnerByUser($lottoType,$lottoDate){
    return LottoNumber::where('lotto_type', $lottoType)
    ->where('lotto_date', $lottoDate)
    ->where('winner_flg', 1)
    ->count();
}

function countUserRegister($userId,$typeUser){
    switch ($typeUser) {
        case 'Company':
            return UsersLevel::where('user_id_company',$userId)->count();
        break;
        case 'Senior':
            return UsersLevel::where('user_id_master',$userId)->count();
        break;
        case 'Master':
            return UsersLevel::where('user_id_agent',$userId)->count();
        break;
        case 'Agent':
            return UsersLevel::where('user_id_subagent',$userId)->count();
        break;
    }
    
}

function getUserLevelByUserId($userId){
    return Users::find($userId)->typeUser->type_name;
}

function getUserIdParentCompanyArrIndex($userIdCompany){
    $result = UsersLevel::where('user_id_company',$userIdCompany)->get();
    $userIdArr = [];
    foreach ($result as $key => $value) {
        $userIdArr[] = $value->user_id;
    }
    return $userIdArr;
}

function getUserIdParentArrIndex($IdParent){
    $result = UsersLevel::where('user_id_parent',$IdParent)->get();
    $userIdArr = [];
    foreach ($result as $key => $value) {
        $userIdArr[] = $value->user_id;
    }
    return $userIdArr;
}

function getLottoListSet($lottoTypeId){
    return LottoListSet::where('lotto_type_id',$lottoTypeId)->Active()->get();
 }

function getLottoRateList($setId){
   return LottoRateList::where('set_id',$setId)->get();
}

function getCreditBalanceByUser($userId){
return Users::find($userId)->credit_balance;
}

function listLottoGroupId(){
    return LottoGroup::get();
}

function strGreenRed($val){
if($val < 0){
return '<span class="text-danger">'.number_format($val,2).'</span>';
}else{
    return '<span class="text-success">'.number_format($val,2).'</span>';
}
}
