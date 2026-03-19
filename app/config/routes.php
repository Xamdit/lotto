<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = 'LoginController';
$route['login']['get'] = 'LoginController/index';
$route['forgot-password']['post'] = 'LoginController/forgotPassword';
$route['reset-password']['get'] = 'LoginController/resetPassword';
$route['renew-password']['post'] = 'LoginController/renewPassword';
$route['logout']['get'] = 'LoginController/logoutAdmin';
$route['checklogin']['post'] = 'LoginController/store';
$route['api/gen_menu']['post'] = 'LoginController/apiGenMenus';
$route['api/authication']['post'] = 'LoginController/apiAuthication';
$route['api/gen-key-aec']['post'] = 'LoginController/genKeyAec';


/** ============================================== */
$route['users_manage']['get'] = 'UserManageController/index';
$route['users_manage']['post'] = 'UserManageController/updateOrCreate';
$route['users_manage/create']['get'] = 'UserManageController/create';
$route['users_manage/(:num)']['get'] = 'UserManageController/edit/$1';
$route['users_manage/destory']['post'] = 'UserManageController/destory';
$route['api/check-username']['post'] = 'UserManageController/apiCheckUsername';
$route['user_credit']['post'] = 'UserManageController/userCredit';
$route['api/get-usertype']['post'] = 'UserManageController/getUserType';
$route['users_manage/show/(:num)']['get'] = 'UserManageController/show/$1';
$route['api/resetpassword']['post'] = 'UserManageController/apiResetpassword';
/** ============================================== */

/** ============================================== */
$route['api/register']['post'] = 'ApiUserManageController/apiRegisterUsers';
$route['api/user-credit']['post'] = 'ApiUserManageController/apiUserCredit'; 
$route['api/finance-history']['post'] = 'ApiUserManageController/apiFinaceHistory';
/** ============================================== */

/** ============================================== */
$route['role_manage']['get'] = 'RoleManageController/index';
$route['role_manage']['post'] = 'RoleManageController/updateOrCreate';
$route['role_manage/destory']['post'] = 'RoleManageController/destory';
/** ============================================== */

/** ============================================== */
$route['history']['get'] = 'HistoryController/index';
/** ============================================== */

/** ============================================== */
$route['setnotify_line']['get'] = 'SetNotifyLineController/index';
$route['setnotify_line']['post'] = 'SetNotifyLineController/updateOrCreate';
/** ============================================== */

/** ============================================== */
$route['notify']['get'] = 'NotifyController/index';
$route['notify']['post'] = 'NotifyController/updateOrCreate';
$route['notify/destory']['post'] = 'NotifyController/destory';
/** ============================================== */

/** ============================================== */
$route['dashbroad']['get'] = 'DashbroadController/index';
$route['api/getbalance']['post'] = 'DashbroadController/apiGetBalance';
$route['api/getbalance2']['post'] = 'DashbroadController/apiGetBalance2';
$route['api/get-detail-balance']['post'] = 'DashbroadController/apiGetDetailBalance';
/** ============================================== */

/** ============================================== */
$route['lotto_category']['get'] = 'LottoManageController/index';
$route['lotto_category']['post'] = 'LottoManageController/updateOrCreate';
$route['lotto_category/create']['get'] = 'LottoManageController/create';
$route['lotto_category_form/:num']['get'] = 'LottoManageController/edit';
$route['lotto_category/destory']['post'] = 'LottoManageController/destory';
$route['lotto_category/suspend']['post'] = 'LottoManageController/suspend';
$route['api/get-reward_group']['post'] = 'LottoManageController/getRewardGroup';
/** ============================================== */

/** ============================================== */
$route['lotto_limit']['get'] = 'LottoLimitController/index';
$route['lotto_limit']['post'] = 'LottoLimitController/updateOrCreate';
$route['lotto_limit/destory']['post'] = 'LottoLimitController/destory';
$route['api/get-lottodate']['post'] = 'LottoLimitController/getLottoDate';

/** ============================================== */

/** ============================================== */
$route['award_discount']['get'] = 'AwardDiscountController/index';
$route['award_discount']['post'] = 'AwardDiscountController/updateOrCreate';
$route['award_discount/destory']['post'] = 'AwardDiscountController/destory';
/** ============================================== */

/** ============================================== */
$route['award_period']['get'] = 'AwardPeriodController/index';
$route['award_period']['post'] = 'AwardPeriodController/updateOrCreate';
$route['award_period/destory']['post'] = 'AwardPeriodController/destory';
/** ============================================== */

/** ============================================== */
$route['lotto_key_number']['get'] = 'LottoKeyNumberController/index';
$route['lotto_key_number']['post'] = 'LottoKeyNumberController/updateOrCreate';
$route['lotto_key_number/destory']['post'] = 'LottoKeyNumberController/destory';
/** ============================================== */

/** ============================================== */
$route['lotto_balance']['get'] = 'LottoBalanceController/index';
$route['lotto_balance']['post'] = 'LottoBalanceController/updateOrCreate';
$route['lotto_balance/destory']['post'] = 'LottoBalanceController/destory';
/** ============================================== */

/** ============================================== */
$route['lotto_award_result']['get'] = 'LottoAwardResultController/index';
$route['lotto_award_result']['post'] = 'LottoAwardResultController/updateOrCreate';
$route['lotto_award_result/destory']['post'] = 'LottoAwardResultController/destory';
$route['api/lotto-reward']['post'] = 'LottoAwardResultController/apiCheckLottoReward';
$route['api/save-lotto-reward']['post'] = 'LottoAwardResultController/apiSaveLottoReward';
$route['api/cli_lotto_award_result']['get'] = 'LottoAwardResultController/apiSaveLottoRewardCLI';
$route['api/cli_lotto_award_result2']['get'] = 'LottoAwardResultController/apiSaveLottoRewardCLI2';
/** ============================================== */

/** ============================================== */
$route['lotto_award_calculate']['get'] = 'LottoAwardCalculateController/index';
$route['lotto_award_calculate/create']['get'] = 'LottoAwardCalculateController/create';
$route['lotto_award_calculate']['post'] = 'LottoAwardCalculateController/updateOrCreate';
$route['lotto_award_calculate/destory']['post'] = 'LottoAwardCalculateController/destory';
$route['api/cal-lotto-risk']['post'] = 'LottoAwardCalculateController/apiCalculateLottoRisk';
$route['api/cal-lotto-risk2']['post'] = 'LottoAwardCalculateController/apiCalculateLottoRisk2';
/** ============================================== */

/** ============================================== */
$route['lotto_figth_number']['get'] = 'LottoFigthNumberController/index';
$route['lotto_figth_number']['post'] = 'LottoFigthNumberController/updateOrCreate';
$route['lotto_figth_number/destory']['post'] = 'LottoFigthNumberController/destory';
$route['api/figthnumber']['post'] = 'LottoFigthNumberController/apiUpdateFigthNumber';
/** ============================================== */

/** ============================================== */
$route['figth_number_category']['get'] = 'LottoFigthNumberControllerCategory/index';
$route['figth_number_category']['post'] = 'LottoFigthNumberControllerCategory/updateOrCreate';
$route['figth_number_category/destory']['post'] = 'LottoFigthNumberControllerCategory/destory';
/** ============================================== */

/** ============================================== */
$route['number_predict']['get'] = 'NumberPredictController/index';
$route['number_predict']['post'] = 'NumberPredictController/updateOrCreate';
$route['number_predict/destory']['post'] = 'NumberPredictController/destory';
$route['api/number-predict']['post'] = 'NumberPredictController/apiNumberPredict';
/** ============================================== */


/** ============================================== */
$route['finance_history']['get'] = 'FinanceHistoryController/index';
/** ============================================== */

/** ============================================== */
$route['bet_result']['get'] = 'BetResultController/index';
$route['bet_result']['post'] = 'BetResultController/updateOrCreate';
$route['bet_result/destory']['post'] = 'BetResultController/destory';
$route['api/getbalance-betresult']['post'] = 'BetResultController/apiGetBalance2';
/** ============================================== */

/** ============================================== */
$route['winner_result']['get'] = 'WinnerResultController/index';
$route['winner_result']['post'] = 'WinnerResultController/updateOrCreate';
$route['winner_result/destory']['post'] = 'WinnerResultController/destory';
/** ============================================== */

/** ============================================== */
$route['manage_credit']['get'] = 'ManageCreditController/index';
$route['manage_credit']['post'] = 'ManageCreditController/updateOrCreate';
$route['manage_credit/destory']['post'] = 'ManageCreditController/destory';
/** ============================================== */

/** ============================================== */
$route['partner_store']['get'] = 'PartnerStoreController/index';
$route['partner_store']['post'] = 'PartnerStoreController/updateOrCreate';
$route['partner_store/destory']['post'] = 'PartnerStoreController/destory';
$route['api/partner_store']['post'] = 'PartnerStoreController/apiPartnerStore';
$route['api/partner_store_update']['post'] = 'PartnerStoreController/apiPartnerStoreUpdate';
/** ============================================== */

/** ============================================== */
$route['discount_setting']['get'] = 'DiscountSettingController/index';
$route['discount_setting']['post'] = 'DiscountSettingController/updateOrCreate';
$route['discount_setting/destory']['post'] = 'DiscountSettingController/destory';
/** ============================================== */

/** ============================================== */
$route['api/report-winlost']['post'] = 'ApiLottoController/apiReportWinLost';
$route['api/report-player']['post'] = 'ApiLottoController/apiReportPlayer';
$route['api/report-lotto-summary']['post'] = 'ApiLottoController/apiReportLottoSummary';
$route['api/report-lotto-summary-category']['post'] = 'ApiLottoController/apiReportLottoSummaryCategory';
$route['api/report-lotto-summary-number']['post'] = 'ApiLottoController/apiReportLottoSummaryNumber';
$route['api/report-lotto-summary-member']['post'] = 'ApiLottoController/apiReportLottoSummaryMember';
$route['api/report-lotto-remain']['post'] = 'ApiLottoController/apiReportLottoRemain';
$route['api/report-lotto-remain-category']['post'] = 'ApiLottoController/apiReportLottoRemainCategory';
$route['api/report-lotto-remain-number']['post'] = 'ApiLottoController/apiReportLottoRemainNumber';
$route['api/report-lotto-remain-member']['post'] = 'ApiLottoController/apiReportLottoRemainMember';
$route['api/report-lotto-setting']['post'] = 'ApiLottoController/apiReportLottoSetting';
$route['api/report-lotto-setting-manage']['post'] = 'ApiLottoController/apiReportLottoSettingManage';
$route['api/update-lotto-setting']['post'] = 'ApiLottoController/apiUpdateLottoSetting';
$route['api/report-lotto-alliance']['post'] = 'ApiLottoController/apiReportLottoAlliance';
$route['api/report-lotto-alliance-settingbonus']['post'] = 'ApiLottoController/apiReportLottoAllianceSettingBonus';
$route['api/update-lotto-alliance-settingbonus']['post'] = 'ApiLottoController/apiUpdateLottoAllianceSettingBonus';
$route['api/lotto-limit']['post'] = 'ApiLottoController/getLottoDeprive';
$route['api/lotto-limit-update']['post'] = 'ApiLottoController/lottoDepriveUpdateOrCreate';
$route['api/lotto-limit-destory']['post'] = 'ApiLottoController/lottoDepriveDestory';

$route['api/lotto-date']['post'] = 'ApiLottoController/getLottoDate';
$route['api/getLottoTypeApi/(:any)']['get'] = 'ApiLottoController/getLottoTypeApi/$1';
$route['api/getLottoTypeApiById/(:any)/(:any)']['get'] = 'ApiLottoController/getLottoTypeApiById/$1/$2';
$route['api/saveResultLotto/(:any)']['post'] = 'ApiLottoController/saveResultLotto/$1';



/** ============================================== */

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
