<?php defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Database\Capsule\Manager as DB;

class Calculratelottoall
{
	private $partnerRateCompany = " IFNULL((SELECT partner_rate/100 FROM tb_lotto_reward_config 
    WHERE user_id = tb_users_level.user_id_company AND lotto_type = ':lottoType' AND lotto_reward_type = tb_lotto_number_dtl.lotto_reward_type limit 1),0)";

	private $partnerRateMaster = " IFNULL((SELECT partner_rate/100 FROM tb_lotto_reward_config 
    WHERE user_id = tb_users_level.user_id_master AND lotto_type = ':lottoType' AND lotto_reward_type = tb_lotto_number_dtl.lotto_reward_type limit 1),0)";

	private $partnerRateAgent = " IFNULL((SELECT partner_rate/100 FROM tb_lotto_reward_config 
    WHERE user_id = tb_users_level.user_id_agent AND lotto_type = ':lottoType' AND lotto_reward_type = tb_lotto_number_dtl.lotto_reward_type limit 1),0)";

	private $partnerRateSubAgent = " IFNULL((SELECT partner_rate/100 FROM tb_lotto_reward_config 
    WHERE user_id = tb_users_level.user_id_subagent AND lotto_type = ':lottoType' AND lotto_reward_type = tb_lotto_number_dtl.lotto_reward_type limit 1),0)";

	public $CI;
	public function __construct()
	{
		$this->CI = get_instance();
		$this->CI->load->model('lottoaward_model');
		$this->lottoaward_model = $this->CI->lottoaward_model;
	}

	public function calculateLottoRisk($request)
	{
		extract($request);

		$findLottoType = LottoType::find($lottoType);
		$resultLottoRewardType = LottoRewardType::where('reward_group_id', $findLottoType->reward_group_id)->get();
		$lottoRewardArr = $resultLottoRewardType->toArray();
		foreach ($lottoRewardArr as $key => $value) {

			$countLottoNumber = LottoNumberDetail::where('lotto_type', $lottoType)
				->where('lotto_reward_type', $value['id'])
				->where('lotto_date', $lottoDate)->get();

			$lottoNumberData = LottoNumberDetail::select('*', DB::raw(
				'
            SUM(amount) as amount,
            SUM(amount*(comm/100)) as lotto_comm'
			))
				->where('lotto_type', $lottoType)
				->where('lotto_reward_type', $value['id'])
				->where('lotto_date', $lottoDate)
				->with('userLevel')
				->groupBy('numbers')->get();
			$lottoNumberDataArr = $lottoNumberData->toArray();
			foreach ($lottoNumberDataArr as $key2 => $value2) {

				$masterPartnerRate = LottoRewardConfig::where('user_id', $value2['user_level']['user_id_master'])
					->where('lotto_type', $value2['lotto_type'])
					->where('lotto_reward_type', $value2['lotto_reward_type'])
					->first();
				$companyPartnerRate = LottoRewardConfig::where('user_id', $value2['user_level']['user_id_company'])
					->where('lotto_type', $value2['lotto_type'])
					->where('lotto_reward_type', $value2['lotto_reward_type'])
					->first();
				$lottoNumberDataArr[$key2]['master_partner_rate'] = empty($masterPartnerRate) ? 0 : $masterPartnerRate->partner_rate;
				$lottoNumberDataArr[$key2]['company_partner_rate'] = empty($companyPartnerRate) ? 0 : $companyPartnerRate->partner_rate;
			}

			$lottoRewardArr[$key]['count_lotto'] = $countLottoNumber->count();
			$lottoRewardArr[$key]['amount'] = $countLottoNumber->sum('amount');
			$lottoRewardArr[$key]['comm'] = $countLottoNumber->sum('comm');
			$lottoRewardArr[$key]['result_lotto_number'] = $countLottoNumber->toArray();
			$lottoRewardArr[$key]['result_lotto_number_risk'] = $lottoNumberDataArr;
		}

		// คำนวนณได้เสีย
		$lottoNumberRisk = LottoNumberDetail::select('tb_lotto_number_data.*', DB::raw(
			"
            SUM(tb_lotto_number_data.amount) as amount,
            SUM(CASE
                WHEN tb_lotto_reward_type.reward_name = '3up' THEN IF(tb_lotto_number_data.numbers = ${valThreeUp}, tb_lotto_number_data.winner_amount,0)  
                ELSE 0
            END) AS winner_amount,
            SUM(tb_lotto_number_data.winner_amount*(tb_lotto_number_data.comm/100)) as lotto_comm"
		))
			->join('tb_lotto_reward_type', 'tb_lotto_number_data.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
			->where('tb_lotto_number_data.lotto_type', $lottoType)
			->where('tb_lotto_number_data.lotto_date', $lottoDate)
			->groupBy('tb_lotto_number_data.user_id')
			->get();
		foreach ($lottoNumberRisk as $key2 => $value2) {
			LottoGainLoseTemp::updateOrcreate([
				'user_id' => $value2->user_id,
				'lotto_type' => $value2->lotto_type,
				'lotto_date' => $lottoDate,
				'special_number' => $valSpecial,
				'three_tong' => $valThreeTong,
				'three_tod' => $valThreeTod,
				'three_up' => $valThreeUp,
				'three_back' => $valThreeBack,
				'two_up' => $valTwoUp,
				'two_down' => $valTwoDown,
				'run_up' => $valRunUp,
				'run_down' => $valRunDown,
			], [
				'user_id' => $value2->user_id,
				'lotto_type' => $value2->lotto_type,
				'lotto_date' => $lottoDate,
				'special_number' => $valSpecial,
				'three_tong' => $valThreeTong,
				'three_tod' => $valThreeTod,
				'three_up' => $valThreeUp,
				'three_back' => $valThreeBack,
				'two_up' => $valTwoUp,
				'two_down' => $valTwoDown,
				'run_up' => $valRunUp,
				'run_down' => $valRunDown,
				'amount' => $value2->amount,
				'ref_lotto_result' => null,
				'user_type_share' => 0,
				'user_type_export_balance' => 0,
				'user_type_winner_amount' => $value2->winner_amount,
				'user_type_comm' => $value2->lotto_comm,
				'user_type_total' => 0,
				'agent_id' => null,
				'agent_type_share' => 0,
				'agent_type_export_balance' => 0,
				'agent_type_winner_amount' => 0,
				'agent_type_comm' => 0,
				'agent_type_total' => 0,
				'subagent_id' => null,
				'subagent_type_share' => 0,
				'subagent_type_export_balance' => 0,
				'subagent_type_winner_amount' => 0,
				'subagent_type_comm' => 0,
				'subagent_type_total' => 0,
				'master_id' => null,
				'master_type_share' => 0,
				'master_type_export_balance' => 0,
				'master_type_winner_amount' => 0,
				'master_type_comm' => 0,
				'master_type_total' => 0,
				'company_id' => null,
				'company_type_share' => 0,
				'company_type_export_balance' => 0,
				'company_type_winner_amount' => 0,
				'company_type_comm' => 0,
				'company_type_total' => 0
			]);
		}

		$resultGainLose = LottoGainLoseTemp::select(
			'*',
			DB::raw('
         SUM(amount) as amount,
         SUM(user_type_share) as user_type_share,
         SUM(user_type_export_balance) as user_type_export_balance,
         SUM(user_type_comm) as user_type_comm,
         SUM(user_type_total) as user_type_total,
         SUM(agent_type_share) as agent_type_share,
         SUM(agent_type_export_balance) as agent_type_export_balance,
         SUM(agent_type_comm) as agent_type_comm,
         SUM(agent_type_total) as agent_type_total,
         SUM(subagent_type_share) as subagent_type_share,
         SUM(subagent_type_export_balance) as subagent_type_export_balance,
         SUM(subagent_type_comm) as subagent_type_comm,
         SUM(subagent_type_total) as subagent_type_total,
         SUM(master_type_share) as master_type_share,
         SUM(master_type_export_balance) as master_type_export_balance,
         SUM(master_type_comm) as master_type_comm,
         SUM(master_type_total) as master_type_total,
         SUM(company_type_share) as company_type_share,
         SUM(company_type_export_balance) as company_type_export_balance,
         SUM(company_type_comm) as company_type_comm,
         SUM(company_type_total) as company_type_total
         ')
		)
			->where('lotto_type', $lottoType)
			->where('lotto_date', $lottoDate)
			->where('special_number', $valSpecial)
			->where('three_tong', $valThreeTong)
			->where('three_tod', $valThreeTod)
			->where('three_up', $valThreeUp)
			->where('three_back', $valThreeBack)
			->where('two_up', $valTwoUp)
			->where('two_down', $valTwoDown)
			->where('run_up', $valRunUp)
			->where('run_down', $valRunDown)
			->groupBy('user_id')
			->with('Users.typeUser', 'LottoType')
			->get();

		$dataResponse = [
			'lotto_risk' => $lottoRewardArr,
			'lotto_gain_lose' => $resultGainLose->toArray()
		];
		return  $dataResponse;
	}

	public function genLottoNumberTodArr($arr, $numberlotto)
	{
		$arr[] = $numberlotto;
		$arr[] = $numberlotto[0] . $numberlotto[2] . $numberlotto[1];
		$arr[] = $numberlotto[1] . $numberlotto[0] . $numberlotto[2];
		$arr[] = $numberlotto[1] . $numberlotto[2] . $numberlotto[0];
		$arr[] = $numberlotto[2] . $numberlotto[0] . $numberlotto[1];
		$arr[] = $numberlotto[2] . $numberlotto[1] . $numberlotto[0];
		return $arr;
	}

	public function genLottoNumberTodCommaArr($numberlotto)
	{
		$commaStr = '' . $numberlotto;
		$commaStr .= ',' . $numberlotto[0] . $numberlotto[2] . $numberlotto[1];
		$commaStr .= ',' . $numberlotto[1] . $numberlotto[0] . $numberlotto[2];
		$commaStr .= ',' . $numberlotto[1] . $numberlotto[2] . $numberlotto[0];
		$commaStr .= ',' . $numberlotto[2] . $numberlotto[0] . $numberlotto[1];
		$commaStr .= ',' . $numberlotto[2] . $numberlotto[1] . $numberlotto[0];
		return $commaStr;
	}

	public function calculateLottoRisk2($request)
	{
		extract($request);
		$lottoDate = convertDateTHSqlNoTime($lottoDate);
		$userId = $_SESSION['users']['user_id'];
		$userType = $_SESSION['users']['type_name'];

		$sqlIdRewardTypeUp = " (select id from tb_lotto_reward_type 
        WHERE  reward_group_id = tb_lotto_type.reward_group_id 
        AND (reward_name='3tong' OR reward_name='3tod' OR reward_name='2up' OR reward_name='runup')
        )";

		$sqlIdRewardTypeDown = "(select id from tb_lotto_reward_type 
        WHERE reward_group_id = tb_lotto_type.reward_group_id 
        AND (reward_name='2down' OR reward_name='rundown'))";

		$sqlSumAmountUp = "(SELECT SUM(amu.amount) FROM tb_lotto_number_dtl amu 
        WHERE amu.lotto_type= '$lottoType' and amu.lotto_date = '$lottoDate'
        AND amu.lotto_reward_type IN $sqlIdRewardTypeUp) as amount_all";

		$sqlSumAmountDown = "(SELECT SUM(amu.amount) FROM tb_lotto_number_dtl amu 
        WHERE amu.lotto_type= '$lottoType' and amu.lotto_date = '$lottoDate'
        AND amu.lotto_reward_type IN $sqlIdRewardTypeDown) as amount_all";


		$strSum = "SUM(tb_lotto_number_dtl.amount) as amount,
        SUM(tb_lotto_number_dtl.winner_amount) as winner_amount,
        SUM(tb_lotto_number_dtl.amount*(tb_lotto_number_dtl.comm/100)) as comm";

		switch ($userType) {
			case 'Company':
				$strUserIdByParenr = "(select id from tb_users_level where user_id_company = '$userId')";
				break;
			case 'Senior':
				$strUserIdByParenr = "(select id from tb_users_level where user_id_master = '$userId')";
				break;
			case 'Master':
				$strUserIdByParenr = "(select id from tb_users_level where user_id_agent = '$userId')";
				break;
			default:
				$strUserIdByParenr = "(select id from tb_users_level where user_id_subagent = '$userId')";
				break;
		}


		$strProfitLoseUp = "(select SUM(t2.amount)-SUM(t2.amount*(t2.comm/100)) from tb_lotto_number_dtl t2
                    where t2.lotto_type= '$lottoType' and t2.lotto_date = '$lottoDate' AND lotto_reward_type IN $sqlIdRewardTypeUp) - SUM(tb_lotto_number_dtl.winner_amount) as profit_loss";

		$userIdParentCompany = ($userType == 'Company') ? getUserIdParentCompanyArrIndex($userId) : [];
		$resultLottoNumberUp = LottoNumberDetail::select('*', 'tb_lotto_type.lotto_group_id', DB::raw("$strSum,$sqlSumAmountUp,$strProfitLoseUp"))
			->join('tb_lotto_type', 'tb_lotto_number_dtl.lotto_type', '=', 'tb_lotto_type.id')
			->where('tb_lotto_number_dtl.lotto_type', $lottoType)
			->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
			->whereIn('user_id', $userIdParentCompany)
			->groupBy('tb_lotto_number_dtl.numbers')
			->orderBy('tb_lotto_number_dtl.lotto_reward_type')
			->orderBy('profit_loss', 'desc');

		if ($valTwoUp != '00' && $valThreeUp == '000') {
			$twoUp0 = "0$valTwoUp";
			$twoUp1 = "1$valTwoUp";
			$twoUp2 = "2$valTwoUp";
			$twoUp3 = "3$valTwoUp";
			$twoUp4 = "4$valTwoUp";
			$twoUp5 = "5$valTwoUp";
			$twoUp6 = "6$valTwoUp";
			$twoUp7 = "7$valTwoUp";
			$twoUp8 = "8$valTwoUp";
			$twoUp9 = "9$valTwoUp";
			$arrLottoUp = [];
			$arrLottoUp[] = $twoUp0; //3 ตัวตรง
			$arrLottoUp[] = $twoUp1;
			$arrLottoUp[] = $twoUp2;
			$arrLottoUp[] = $twoUp3;
			$arrLottoUp[] = $twoUp4;
			$arrLottoUp[] = $twoUp5;
			$arrLottoUp[] = $twoUp6;
			$arrLottoUp[] = $twoUp7;
			$arrLottoUp[] = $twoUp8;
			$arrLottoUp[] = $twoUp9;
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp0); //เลข 3 ตัว tod
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp1);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp2);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp3);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp4);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp5);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp6);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp7);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp8);
			$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp9);
			$arrLottoUp[] = $valTwoUp[1]; //วิ่งบน
			$resultLottoNumberUp = $resultLottoNumberUp->whereIn('numbers', $arrLottoUp);
		}

		if ($valThreeUp != '000') {
			$arrLottoUp = explode(",", $valThreeTod);
			$arrLottoUp[] = $valThreeUp;
			$arrLottoUp[] = $valTwoUp;
			$arrLottoUp[] = $valRunUp;
			$resultLottoNumberUp = $resultLottoNumberUp->whereIn('numbers', $arrLottoUp);
		}

		$strProfitLoseDown = "(select SUM(t2.amount)-SUM(t2.amount*(t2.comm/100)) from tb_lotto_number_dtl as t2
        where t2.lotto_type= '$lottoType' and t2.lotto_date = '$lottoDate' AND t2.lotto_reward_type IN $sqlIdRewardTypeDown) - SUM(tb_lotto_number_dtl.winner_amount) as profit_loss";
		$resultLottoNumberDown = LottoNumberDetail::select('*', 'tb_lotto_type.lotto_group_id', DB::raw("$strSum,$sqlSumAmountDown,$strProfitLoseDown"))
			->join('tb_lotto_type', 'tb_lotto_number_dtl.lotto_type', '=', 'tb_lotto_type.id')
			->where('tb_lotto_number_dtl.lotto_type', $lottoType)
			->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
			->whereIn('user_id', $userIdParentCompany)
			->groupBy('tb_lotto_number_dtl.numbers')
			->orderBy('profit_loss', 'desc');

		if ($valThreeUp != '000') {
			$arrLottoDown = [];
			$arrLottoDown[] = $valTwoDown;
			$arrLottoDown[] = $valRunDown;

			$resultLottoNumberDown = $resultLottoNumberDown->whereIn('numbers', $arrLottoDown);
		}

		$resultLottoNumberUp = $resultLottoNumberUp->whereRaw(DB::raw("lotto_reward_type IN 
        (select id from tb_lotto_reward_type 
        WHERE  reward_group_id = tb_lotto_type.reward_group_id AND (reward_name='3tong' OR reward_name='3tod' OR reward_name='2up' OR reward_name='runup')
        )"));
		$resultLottoNumberUpSql =  $resultLottoNumberUp;
		$resultLottoNumberUpSql = $resultLottoNumberUp->toSql();
		$resultLottoNumberUp = $resultLottoNumberUp->get();

		$resultLottoNumberDown = $resultLottoNumberDown->whereRaw(DB::raw("lotto_reward_type IN 
        (select id from tb_lotto_reward_type WHERE reward_group_id = tb_lotto_type.reward_group_id AND (reward_name='2down' OR reward_name='rundown'))"))
			->get();

		$partnerRateMaster = str_replace(":lotto_type", $lottoType, $this->partnerRateMaster);
		$partnerRateCompany = str_replace(":lotto_type", $lottoType, $this->partnerRateCompany);

		$strAmountAll = "(SELECT SUM(t2.amount) FROM tb_lotto_number_dtl t2
        WHERE t2.lotto_type= '$lottoType' AND t2.lotto_date = '$lottoDate' AND t2.user_id IN $strUserIdByParenr)";

		$strCommAll = "(SELECT SUM(t2.amount*(t2.comm/100)) FROM tb_lotto_number_dtl t2
        WHERE t2.lotto_type= '$lottoType' AND t2.lotto_date = '$lottoDate' AND t2.user_id IN $strUserIdByParenr)";


		$strProfitLoseSummary = "$strAmountAll - 
        (SUM(tb_lotto_number_dtl.winner_amount)+ $strCommAll)";


		$resultSummary = LottoNumberDetail::select('tb_lotto_number_dtl.*', 'tb_users_level.user_id_master', DB::raw("
        $strSum,
        $strAmountAll as amount_all,
        $strAmountAll*$partnerRateMaster as amount_master,
        SUM(tb_lotto_number_dtl.winner_amount)*$partnerRateMaster as winner_amount_master,
        SUM(tb_lotto_number_dtl.amount*(tb_lotto_number_dtl.comm/100))*$partnerRateMaster as comm_amount_master,
        $strAmountAll*$partnerRateCompany as amount_company,
        SUM(tb_lotto_number_dtl.winner_amount)*$partnerRateCompany as winner_amount_company,
        SUM(tb_lotto_number_dtl.amount*(tb_lotto_number_dtl.comm/100))*$partnerRateCompany as comm_amount_company,
        $strProfitLoseSummary as profit_loss,
        $strProfitLoseSummary * $partnerRateMaster as profit_loss_master,
        $strProfitLoseSummary * $partnerRateCompany as profit_loss_company,
        $partnerRateMaster as partner_rate_master,
        $partnerRateCompany as partner_rate_company
        "))
			->join('tb_users_level', 'tb_users_level.user_id', '=', 'tb_lotto_number_dtl.user_id')
			->with('userLevel.userIdMaster')
			->where('tb_lotto_number_dtl.lotto_type', $lottoType)
			->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
			->groupBy('tb_users_level.user_id_master')
			->orderBy('profit_loss', 'desc');

		if ($valThreeUp != '000') {
			$arrLottoSum = explode(",", $valThreeTod);
			$arrLottoSum[] = $valThreeUp;
			$arrLottoSum[] = $valTwoUp;
			$arrLottoSum[] = $valRunUp;
			$arrLottoSum[] = $valTwoDown;
			$arrLottoSum[] = $valRunDown;
			$resultSummary = $resultSummary->whereIn('numbers', $arrLottoSum);
		}

		$resultSummary = $resultSummary->get();


		$dataResponse = [
			'lotto_up' => $resultLottoNumberUp->toArray(),
			'lotto_down' => $resultLottoNumberDown->toArray(),
			'lotto_risk' => $resultSummary->toArray()
		];

		return $dataResponse;
	}

	public function calculateLottoRisk3($request)
	{
		extract($request);
		$lottoDate = convertDateTHSqlNoTime($lottoDate);
		$userId = $_SESSION['users']['user_id'];
		$userType = $_SESSION['users']['type_name'];
		if ($userType == 'Company') {

			/**============================NumberUP============================= **/
			$resLottoDtl = LottoNumberDetail::select(DB::raw("SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received,
        SUM(IFNULL(tb_lotto_number_dtl.comm,0)) as comm"))
				->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
				->whereRaw("(tb_lotto_reward_type.reward_name = '3tong'
          or tb_lotto_reward_type.reward_name = '3tod' or tb_lotto_reward_type.reward_name = '2up'
          or tb_lotto_reward_type.reward_name = 'runup')")
				->where('tb_lotto_number_dtl.lotto_type', $lottoType)
				->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
				->where('tb_lotto_number_dtl.user_id', $userId)
				->where('tb_lotto_number_dtl.flag', '1');

			$resLottoDtl = $resLottoDtl->first();
			$receivedAllUp = $resLottoDtl->received;
			$commAll = $resLottoDtl->comm;

			$resultLottoNumberUp = LottoNumberDetail::select(DB::raw("
            $receivedAllUp as received_all_type,
            tb_lotto_number_dtl.lotto_reward_type,
            $commAll as comm_all_type,
            tb_lotto_number_dtl.numbers,
            tb_lotto_reward_type.reward_name,
            SUM(tb_lotto_number_dtl.received) as received,
            SUM(tb_lotto_number_dtl.winner_amount) as winner_amount,
            SUM(tb_lotto_number_dtl.comm) as comm,
            $receivedAllUp + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount) as profit_lose,
            (($receivedAllUp + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount))/$receivedAllUp)*100 as persen_profit_lose
        "))
				->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
				->whereRaw("(tb_lotto_reward_type.reward_name = '3tong'
        or tb_lotto_reward_type.reward_name = '3tod' or tb_lotto_reward_type.reward_name = '2up'
        or tb_lotto_reward_type.reward_name = 'runup')")
				->where('tb_lotto_number_dtl.lotto_type', $lottoType)
				->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
				->where('tb_lotto_number_dtl.user_id', $userId)
				->where('tb_lotto_number_dtl.flag', '1')
				->groupBy('tb_lotto_number_dtl.numbers')
				->orderBy('tb_lotto_number_dtl.lotto_reward_type')
				->orderBy('profit_lose', 'desc');
			$arrLottoUp = [];
			if ($valTwoUp != '00' && $valThreeUp == '000') {
				$twoUp0 = "0$valTwoUp";
				$twoUp1 = "1$valTwoUp";
				$twoUp2 = "2$valTwoUp";
				$twoUp3 = "3$valTwoUp";
				$twoUp4 = "4$valTwoUp";
				$twoUp5 = "5$valTwoUp";
				$twoUp6 = "6$valTwoUp";
				$twoUp7 = "7$valTwoUp";
				$twoUp8 = "8$valTwoUp";
				$twoUp9 = "9$valTwoUp";

				$arrLottoUp[] = $valTwoUp; //2 ตัวบน
				$arrLottoUp[] = $twoUp0; //3 ตัวตรง
				$arrLottoUp[] = $twoUp1;
				$arrLottoUp[] = $twoUp2;
				$arrLottoUp[] = $twoUp3;
				$arrLottoUp[] = $twoUp4;
				$arrLottoUp[] = $twoUp5;
				$arrLottoUp[] = $twoUp6;
				$arrLottoUp[] = $twoUp7;
				$arrLottoUp[] = $twoUp8;
				$arrLottoUp[] = $twoUp9;
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp0); //เลข 3 ตัว tod
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp1);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp2);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp3);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp4);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp5);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp6);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp7);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp8);
				$arrLottoUp = $this->genLottoNumberTodArr($arrLottoUp, $twoUp9);
				$arrLottoUp[] = $valTwoUp[1]; //วิ่งบน

				$resultLottoNumberUp = $resultLottoNumberUp->whereIn('tb_lotto_number_dtl.numbers', $arrLottoUp);
			}

			if ($valThreeUp != '000') {
				$arrLottoUp = explode(",", $valThreeTod);
				$arrLottoUp[] = $valThreeUp;
				$arrLottoUp[] = $valTwoUp;
				$arrLottoUp[] = $valRunUp;
				$resultLottoNumberUp = $resultLottoNumberUp->whereIn('tb_lotto_number_dtl.numbers', $arrLottoUp);
			}

			$resultLottoNumberUp = $resultLottoNumberUp->get()->toArray();
			/**============================End NumberUP============================= **/
			/**============================NumberDown============================= **/

			$resLottoDtlDown = LottoNumberDetail::select(DB::raw("SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received,
        SUM(IFNULL(tb_lotto_number_dtl.comm,0)) as comm"))
				->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
				->whereRaw("(tb_lotto_reward_type.reward_name = '3down'
    or tb_lotto_reward_type.reward_name = '2down'
    or tb_lotto_reward_type.reward_name = 'rundown')")
				->where('tb_lotto_number_dtl.lotto_type', $lottoType)
				->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
				->where('tb_lotto_number_dtl.user_id', $userId)
				->where('tb_lotto_number_dtl.flag', '1');

			$resLottoDtlDown = $resLottoDtlDown->first();
			$receivedAllDown = $resLottoDtlDown->received;
			$commAllDown = $resLottoDtlDown->comm;

			$resultLottoNumberDown = LottoNumberDetail::select(DB::raw("
        $receivedAllDown as received_all_type,
        tb_lotto_number_dtl.lotto_reward_type,
        $commAllDown as comm_all_type,
        tb_lotto_number_dtl.numbers,
        tb_lotto_reward_type.reward_name,
        SUM(tb_lotto_number_dtl.received) as received,
        SUM(tb_lotto_number_dtl.winner_amount) as winner_amount,
        SUM(tb_lotto_number_dtl.comm) as comm,
        $receivedAllDown + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount) as profit_lose,
        (($receivedAllDown + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount))/$receivedAllDown)*100 as persen_profit_lose
    "))
				->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
				->whereRaw("(tb_lotto_reward_type.reward_name = '3down'
    or tb_lotto_reward_type.reward_name = '2down'
    or tb_lotto_reward_type.reward_name = 'rundown')")
				->where('tb_lotto_number_dtl.lotto_type', $lottoType)
				->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
				->where('tb_lotto_number_dtl.user_id', $userId)
				->where('tb_lotto_number_dtl.flag', '1')
				->groupBy('tb_lotto_number_dtl.numbers')
				->orderBy('tb_lotto_number_dtl.lotto_reward_type')
				->orderBy('profit_lose', 'desc');
			$arrLottoDown = [];
			if ($valTwoDown != '00') {
				$arrLottoDown[] = $valTwoDown;
				$arrLottoDown[] = $valRunDown;

				$resultLottoNumberDown = $resultLottoNumberDown->whereIn('tb_lotto_number_dtl.numbers', $arrLottoDown);
			}
			$resultLottoNumberDown = $resultLottoNumberDown->get()->toArray();;
			/**============================End NumberDown============================= **/
			/**============================NumberSummary============================= **/

			$resLottoDtlAll = LottoNumberDetail::select(DB::raw("SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received,
        SUM(IFNULL(tb_lotto_number_dtl.comm,0)) as comm"))
				->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
				->where('tb_lotto_number_dtl.lotto_type', $lottoType)
				->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
				->where('tb_lotto_number_dtl.user_id', $userId)
				->where('tb_lotto_number_dtl.flag', '1');
			$resLottoDtlAll = $resLottoDtlAll->first();
			$receivedAll = $resLottoDtlAll->received;

			$resultLottoNumberCompany = LottoNumberDetail::select(DB::raw("
        $receivedAll as amount,
        SUM(tb_lotto_number_dtl.received) as received,
        SUM(tb_lotto_number_dtl.winner_amount) as winner_amount,
        SUM(tb_lotto_number_dtl.comm) as comm,
        $receivedAll + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount) as profit_lose,
        (($receivedAll + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount))/$receivedAll)*100 as persen_profit_lose
        "))
				->where('tb_lotto_number_dtl.lotto_type', $lottoType)
				->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
				->where('tb_lotto_number_dtl.user_id', $userId)
				->where('tb_lotto_number_dtl.flag', '1');

			$idMasterArr = getUserIdParentArrIndex($userId);

			$resMasterAmountAll = ViewNumberDetail::select(DB::raw("SUM(IFNULL(view_number_dtl.received,0)) as amount,
            SUM(IFNULL(view_number_dtl.comm,0)) as comm"))
				->where('view_number_dtl.lotto_type', $lottoType)
				->where('view_number_dtl.lotto_date', $lottoDate)
				->whereIn('view_number_dtl.user_dtl', $idMasterArr)
				->where('view_number_dtl.dtl_flag', '1');

			$resMasterAmountAll = $resMasterAmountAll->first();
			$masterAmountAll = $resMasterAmountAll->amount;
			$resultLottoNumberMasterArr = [];



			if ($valThreeUp != '000') {
				$arrLottoSum = explode(",", $valThreeTod);
				$arrLottoSum[] = $valThreeUp;
				$arrLottoSum[] = $valTwoUp;
				$arrLottoSum[] = $valRunUp;
				$arrLottoSum[] = $valTwoDown;
				$arrLottoSum[] = $valRunDown;
				$sqlWhereRawSummary = "(";
				$i = 0;
				foreach ($resultLottoNumberUp as $key => $value) {
					$lottoRewardType = $value['lotto_reward_type'];
					$number = $value['numbers'];
					if ($i == 0) {
						$sqlWhereRawSummary  .= "(tb_lotto_number_dtl.lotto_reward_type = $lottoRewardType and tb_lotto_number_dtl.numbers = $number)";
					} else {
						$sqlWhereRawSummary  .= " OR (tb_lotto_number_dtl.lotto_reward_type = $lottoRewardType and tb_lotto_number_dtl.numbers = $number)";
					}
					$i++;
				}

				foreach ($resultLottoNumberDown as $key => $value) {
					$lottoRewardType = $value['lotto_reward_type'];
					$number = $value['numbers'];
					if ($i == 0) {
						$sqlWhereRawSummary  .= "(tb_lotto_number_dtl.lotto_reward_type = $lottoRewardType and tb_lotto_number_dtl.numbers = $number)";
					} else {
						$sqlWhereRawSummary  .= " OR (tb_lotto_number_dtl.lotto_reward_type = $lottoRewardType and tb_lotto_number_dtl.numbers = $number)";
					}
					$i++;
				}

				$sqlWhereRawSummary .= ")";

				$resultLottoNumberCompany = $resultLottoNumberCompany->whereRaw($sqlWhereRawSummary);


				foreach ($idMasterArr as $key => $value) {

					$resReceivedByMaster = LottoNumberDetail::select(DB::raw("
                        SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received
                        "))
						->where('tb_lotto_number_dtl.lotto_type', $lottoType)
						->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
						->where('tb_lotto_number_dtl.user_id', $value)
						->where('tb_lotto_number_dtl.flag', '1')
						->first();

					$receivedByMaster = empty($resReceivedByMaster->received) ? 0 : $resReceivedByMaster->received;

					$resultLottoNumberMaster1 = LottoNumberDetail::select(DB::raw("
                    tb_users.username,
                    $receivedByMaster as amount_all,
                    SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received,
                    SUM(IFNULL(tb_lotto_number_dtl.winner_amount,0)) as winner_amount,
                    SUM(IFNULL(tb_lotto_number_dtl.comm,0)) as comm,
                    $receivedByMaster + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount) as profit_lose,
                    (( $receivedByMaster + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount))/$receivedByMaster)*100 as persen_profit_lose
                    "))
						->join('tb_users', 'tb_users.id', '=', 'tb_lotto_number_dtl.user_id')
						->where('tb_lotto_number_dtl.lotto_type', $lottoType)
						->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
						->where('tb_lotto_number_dtl.user_id', $value)
						->where('tb_lotto_number_dtl.flag', '1')
						->whereRaw($sqlWhereRawSummary)
						->first();

					if (!empty($resultLottoNumberMaster1->username)) {
						$resultLottoNumberMasterArr[] = $resultLottoNumberMaster1->toArray();
					} else {
						$resultLottoNumberMaster2 = LottoNumberDetail::select(DB::raw("
                        tb_users.username,
                       SUM(IFNULL(tb_lotto_number_dtl.received,0)) as amount_all,
                        SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received,
                        SUM(0) as winner_amount,
                        SUM(IFNULL(tb_lotto_number_dtl.comm,0)) as comm,
                       SUM(IFNULL(tb_lotto_number_dtl.received,0)) + SUM(tb_lotto_number_dtl.comm) + SUM(0) as profit_lose,
                        ((SUM(IFNULL(tb_lotto_number_dtl.received,0)) + SUM(tb_lotto_number_dtl.comm) + SUM(tb_lotto_number_dtl.winner_amount))/$masterAmountAll)*100 as persen_profit_lose
                        "))
							->join('tb_users', 'tb_users.id', '=', 'tb_lotto_number_dtl.user_id')
							->where('tb_lotto_number_dtl.lotto_type', $lottoType)
							->where('tb_lotto_number_dtl.lotto_date', $lottoDate)
							->where('tb_lotto_number_dtl.user_id', $value)
							->where('tb_lotto_number_dtl.flag', '1')
							->first();

						$resultLottoNumberMasterArr[] = $resultLottoNumberMaster2->toArray();
					}
				}
			}

			$resultSummary = [];
			$sqlNumberCompany = $resultLottoNumberCompany;
			$sqlNumberCompany = $sqlNumberCompany->toSql();
			$resultSummary['summary_comm'] = $resultLottoNumberCompany->get()->toArray();
			$resultSummary['summary_master'] = $resultLottoNumberMasterArr;
			/**============================End NumberSummary============================= **/
		} else {
			$resultLottoNumberUp = [];
			$resultLottoNumberDown = [];
			$resultSummary = [];
		}

		$dataResponse = [
			'lotto_up' => $resultLottoNumberUp,
			'lotto_down' => $resultLottoNumberDown,
			'lotto_risk' => $resultSummary,
			'sqlsummaryCompany' => $sqlNumberCompany,
			'idMasterArr' => $idMasterArr

		];

		return $dataResponse;
	}

	public function calDashbroad($reqest)
	{
		extract($reqest);

		$partnerRateCompany = str_replace(":lotto_type", 'tb_lotto_number_data.lotto_type', $this->partnerRateCompany);
		$partnerRateMaster = str_replace(":lotto_type", 'tb_lotto_number_data.lotto_type', $this->partnerRateMaster);
		$partnerRateAgent = str_replace(":lotto_type", 'tb_lotto_number_data.lotto_type', $this->partnerRateAgent);
		$partnerRateSubAgent = str_replace(":lotto_type", 'tb_lotto_number_data.lotto_type', $this->partnerRateSubAgent);

		$sqlWinnerAmount = "SUM(IF(tb_lotto_number_data.winner_flg = 1,tb_lotto_number_data.winner_amount,0))";
		$sqlComm = "SUM(tb_lotto_number_data.amount*(tb_lotto_number_data.comm/100))";
		$resultBalance = LottoNumberDetail::select('tb_lotto_number_data.*', DB::raw("
         SUM(tb_lotto_number_data.amount) as amount,
         $sqlWinnerAmount as winner_amount,
		 $sqlComm as comm,
         $sqlWinnerAmount + $sqlComm as sum_amount1,
         $partnerRateCompany as partner_rate_company,
         $partnerRateMaster as partner_rate_master,
         $partnerRateAgent as partner_rate_agent,
         $partnerRateSubAgent as partner_rate_subagent
		 "))
			->join('tb_users_level', 'tb_lotto_number_data.user_id', '=', 'tb_users_level.id');
		$resultBalance = $resultBalance->with('user.typeUser')
			->with('lottoType')
			->where('tb_lotto_number_data.flag', '!=', '0')
			->whereIn('tb_lotto_number_data.lotto_type', $lottoTypeArr)
			->groupBy('tb_lotto_number_data.user_id')
			->groupBy('tb_lotto_number_data.lotto_type')
			->get();
		$response = [
			'data_balance' => $resultBalance->toArray()
		];
		return $response;
	}

	public function calDashbroad2($reqest)
	{
		extract($reqest);
		$sqlDateStart = convertDateTHSqlNoTime($dateStart);
		$sqlDateEnd = convertDateTHSqlNoTime($dateEnd);
		$resultBalance = LottoNumberDetail::select('tb_lotto_number_dtl.*', DB::raw("
        tb_lotto_number_data.user_id as number_data_user_id,
        SUM(tb_lotto_number_dtl.amount) as amount,
        SUM(tb_lotto_number_dtl.received) as received,
        SUM(tb_lotto_number_dtl.send) as send,
        SUM(tb_lotto_number_dtl.comm) as comm,
        SUM(tb_lotto_number_dtl.reward) as reward,
        SUM(tb_lotto_number_dtl.winner_amount) as winner_amount
        "))
			->join('tb_lotto_number_data', 'tb_lotto_number_dtl.data_id', '=', 'tb_lotto_number_data.id')
			->with('user.typeUser')
			->with('lottoType')
			->where('tb_lotto_number_dtl.flag', '!=', '0')
			->whereIn('tb_lotto_number_dtl.lotto_type', $lottoTypeArr)
			->whereBetween('tb_lotto_number_dtl.lotto_date', [$sqlDateStart, $sqlDateEnd])
			->groupBy('tb_lotto_number_dtl.data_id')
			->groupBy('tb_lotto_number_dtl.user_id')
			->groupBy('tb_lotto_number_dtl.lotto_type')
			->get();

		$resultBalance = $resultBalance->toArray();

		$responseSortData = [];
		// dd($resultBalance);

		foreach ($resultBalance as $key => $val) {
			$keyLottoTypeId = $val['lotto_type']['id'];
			$keyNumberDataId = $val['data_id'];
			$keyTypeUser = $val['user']['type_user']['type_name'];
			$responseSortData[$keyLottoTypeId]['lotto_type'] = $keyLottoTypeId;
			$responseSortData[$keyLottoTypeId]['lotto_type_name'] = $val['lotto_type']['lotto_name'];
			$responseSortData[$keyLottoTypeId]['list'][$keyNumberDataId]['amount'] = $val['amount'];
			$responseSortData[$keyLottoTypeId]['list'][$keyNumberDataId]['user'] = Users::with('typeUser')->find($val['number_data_user_id']);
			$responseSortData[$keyLottoTypeId]['list'][$keyNumberDataId][$keyTypeUser] = $val;
		}
		$response = [
			'data_balance' => $responseSortData
		];

		return $response;
	}

	public function calDashbroad3($reqest, $ObjDB = null)
	{
		extract($reqest);
		$userId = empty($userIdSelect) ? $_SESSION['users']['user_id'] : $userIdSelect;
		$userType = getUserLevelByUserId($userId);

		$resUserIdArr = getIdChildrenByUserLvArr($userId);

		$sqlDateStart = convertDateTHSqlNoTime($dateStart);
		$sqlDateEnd = convertDateTHSqlNoTime($dateEnd);

		if (empty($ObjDB)) {
			$ObjDB = new ViewNumberResult;
		}

		$strTb = $ObjDB->getTable();

		$resultBalance = $ObjDB::select(DB::raw("
         $strTb.user_key,
         $strTb.username,
         $strTb.username_company,
         $strTb.username_master,
         $strTb.username_agent,
         $strTb.username_subagent,
         tb_users_level.user_id_company,
         tb_users_level.user_id_master,
         tb_users_level.user_id_agent,
         tb_users_level.user_id_subagent,
         $strTb.type_company,
         $strTb.type_master,
         $strTb.type_agent,
         $strTb.type_subagent,
         tb_users_type.type_name,
         $strTb.lotto_type,
         SUM($strTb.amount) as amount,
         SUM($strTb.subagt_send) as subagt_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.subagt_winner,0)) as subagt_winner,
         SUM($strTb.subagt_comm) as subagt_comm,
         SUM($strTb.subagt_received) as subagt_received,
         SUM($strTb.agt_send) as agt_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.agt_winner,0)) as agt_winner,
         SUM($strTb.agt_comm) as agt_comm,
         SUM($strTb.agt_received) as agt_received,
         SUM($strTb.mas_send) as mas_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.mas_winner,0)) as mas_winner,
         SUM($strTb.mas_comm) as mas_comm,
         SUM($strTb.mas_received) as mas_received,
         SUM($strTb.comp_send) as comp_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.comp_winner,0)) as comp_winner,
         SUM($strTb.comp_comm) as comp_comm,
         SUM($strTb.comp_received) as comp_received
         "))
			->join('tb_users', 'tb_users.id', '=', "$strTb.user_key")
			->join('tb_users_level', 'tb_users_level.user_id', '=', "$strTb.user_key")
			->join('tb_users_type', 'tb_users_type.id', '=', 'tb_users.type_user')
			->with('lottoType')
			->whereIn("$strTb.lotto_type", $lottoTypeArr)
			->whereIn("$strTb.user_key", $resUserIdArr)
			->whereBetween("$strTb.lotto_date", [$sqlDateStart, $sqlDateEnd]);

		switch ($userType) {
			case 'Company':
				$resultBalance = $resultBalance->groupBy("tb_users_level.user_id_master");
				break;
			case 'Senior':
				$resultBalance = $resultBalance->groupBy("tb_users_level.user_id_agent");
				break;
			default:
				$resultBalance = $resultBalance->groupBy("tb_users_level.user_id_subagent");
				break;
		}

		$resultBalance = $resultBalance->groupBy("$strTb.lotto_type")
			->get();

		$response = [
			'data_balance' => $resultBalance->toArray()
		];
		return $response;
	}

	public function calDashbroadDetail($reqest, $ObjDB = null)
	{
		extract($reqest);

		$userId = $userIdSelect;
		$sqlDateStart = convertDateTHSqlNoTime($dateStart);
		$sqlDateEnd = convertDateTHSqlNoTime($dateEnd);

		if (empty($ObjDB)) {
			$ObjDB = new ViewNumberResult;
		}

		$strTb = $ObjDB->getTable();

		$resultBalance = $ObjDB::select(DB::raw("
         $strTb.user_key,
         $strTb.numbers,
         $strTb.lotto_date,
         $strTb.order_id,
         $strTb.comm,
         $strTb.reward,
         SUM(IF($strTb.winner_flg = 1,$strTb.winner_amount,0)) as winner_amount,
         $strTb.username,
         $strTb.username_company,
         $strTb.username_master,
         $strTb.username_agent,
         $strTb.username_subagent,
         tb_users_level.user_id_company,
         tb_users_level.user_id_master,
         tb_users_level.user_id_agent,
         tb_users_level.user_id_subagent,
         $strTb.type_company,
         $strTb.type_master,
         $strTb.type_agent,
         $strTb.type_subagent,
         tb_users_type.type_name,
         $strTb.lotto_type,
         SUM($strTb.amount) as amount,
         SUM($strTb.subagt_send) as subagt_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.subagt_winner,0)) as subagt_winner,
         SUM($strTb.subagt_comm) as subagt_comm,
         SUM($strTb.subagt_received) as subagt_received,
         SUM($strTb.agt_send) as agt_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.agt_winner,0)) as agt_winner,
         SUM($strTb.agt_comm) as agt_comm,
         SUM($strTb.agt_received) as agt_received,
         SUM($strTb.mas_send) as mas_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.mas_winner,0)) as mas_winner,
         SUM($strTb.mas_comm) as mas_comm,
         SUM($strTb.mas_received) as mas_received,
         SUM($strTb.comp_send) as comp_send,
         SUM(IF($strTb.winner_flg = 1,$strTb.comp_winner,0)) as comp_winner,
         SUM($strTb.comp_comm) as comp_comm,
         SUM($strTb.comp_received) as comp_received
         "))
			->join('tb_users', 'tb_users.id', '=', "$strTb.user_key")
			->join('tb_users_level', 'tb_users_level.user_id', '=', "$strTb.user_key")
			->join('tb_users_type', 'tb_users_type.id', '=', 'tb_users.type_user')
			->with('lottoType')
			->whereIn("$strTb.lotto_type", $lottoTypeArr)
			->where("$strTb.user_key", $userId)
			->whereBetween("$strTb.lotto_date", [$sqlDateStart, $sqlDateEnd])
			->groupBy("$strTb.order_id")
			->groupBy("$strTb.lotto_type")
			->get();

		$response = [
			'data_balance' => $resultBalance->toArray()
		];


		return $response;
	}

	public function checkLottoReward($request)
	{
		extract($request);
		$result = LottoResult::find($lottoResultId);
		if (!$result) {
			return [];
		}
		$lottoType = $result->lotto_type;
		$resRewardType = LottoRewardType::where('reward_group_id', $result->lottoType->reward_group_id)->get();
		$resultDate = $result->result_date;
		$sqlSumAmount = "(SELECT SUM(amount) FROM tb_lotto_number_data 
        WHERE lotto_type = '$lottoType' AND lotto_date = '$resultDate')";
		$sqlSumComm = "(SELECT SUM(amount*(comm/100)) FROM tb_lotto_number_data 
        WHERE lotto_type = '$lottoType' AND lotto_date = '$resultDate')";

		foreach ($resRewardType as $key) {
			switch ($key->reward_name) {
				case '3tong':
					$response[] = LottoNumber::select(DB::raw("
                        COUNT(*) as count_lotto,
                        ('$result->three_up') as lotto_number,
                        ('$key->description') as lotto_description,
                        numbers,
                        IFNULL(SUM(amount),0) as amount,
                        IFNULL(SUM(winner_amount),0) as winner_amount,
                        IFNULL($sqlSumAmount - $sqlSumComm - IFNULL(SUM(winner_amount),0),0) as profit_lose
                        "))
						->where('lotto_reward_type', $key->id)
						->where('lotto_type', $lottoType)
						->where('lotto_date', $result->result_date)
						->whereIn('numbers', [$result->three_up])
						->first();
					break;
				case '3tod':
					$response[] = LottoNumber::select(DB::raw("
                        COUNT(*) as count_lotto,
                        ('$result->three_tod') as lotto_number,
                        ('$key->description') as lotto_description,
                        numbers,
                        IFNULL(SUM(amount),0) as amount,
                        IFNULL(SUM(winner_amount),0) as winner_amount,
                        IFNULL($sqlSumAmount - $sqlSumComm - IFNULL(SUM(winner_amount),0),0) as profit_lose
                        "))
						->where('lotto_reward_type', $key->id)
						->where('lotto_type', $lottoType)
						->where('lotto_date', $result->result_date)
						->whereIn('numbers', [$result->three_tod])
						->first();
					break;
				case '3down':
					$response[] = LottoNumber::select(DB::raw("
                        COUNT(*) as count_lotto,
                        ('$result->three_front,$result->three_back') as lotto_number,
                        ('$key->description') as lotto_description,
                        numbers,
                        IFNULL(SUM(amount),0) as amount,
                        IFNULL(SUM(winner_amount),0) as winner_amount,
                        IFNULL($sqlSumAmount - $sqlSumComm - IFNULL(SUM(winner_amount),0),0) as profit_lose
                        "))
						->where('lotto_reward_type', $key->id)
						->where('lotto_type', $lottoType)
						->where('lotto_date', $result->result_date)
						->whereIn('numbers', [$result->three_front, $result->three_back])
						->first();
					break;
				case '2up':
					$response[] = LottoNumber::select(DB::raw("
                    COUNT(*) as count_lotto,
                    ('$result->two_up') as lotto_number,
                    ('$key->description') as lotto_description,
                    numbers,
                    IFNULL(SUM(amount),0) as amount,
                    IFNULL(SUM(winner_amount),0) as winner_amount,
                    IFNULL($sqlSumAmount - $sqlSumComm - IFNULL(SUM(winner_amount),0),0) as profit_lose
                    "))
						->where('lotto_reward_type', $key->id)
						->where('lotto_type', $lottoType)
						->where('lotto_date', $result->result_date)
						->whereIn('numbers', explode(",", $result->two_up))
						->first();
				case '2down':
					$response[] = LottoNumber::select(DB::raw("
                    COUNT(*) as count_lotto,
                    ('$result->two_down') as lotto_number,
                    ('$key->description') as lotto_description,
                    numbers,
                    IFNULL(SUM(amount),0) as amount,
                    IFNULL(SUM(winner_amount),0) as winner_amount,
                    IFNULL($sqlSumAmount - $sqlSumComm - IFNULL(SUM(winner_amount),0),0) as profit_lose
                    "))
						->where('lotto_reward_type', $key->id)
						->where('lotto_type', $lottoType)
						->where('lotto_date', $result->result_date)
						->whereIn('numbers', [$result->two_down])
						->first();
					break;
				case 'runup':
					$response[] = LottoNumber::select(DB::raw("
                    COUNT(*) as count_lotto,
                    ('$result->run_up') as lotto_number,
                    ('$key->description') as lotto_description,
                    numbers,
                    IFNULL(SUM(amount),0) as amount,
                    IFNULL(SUM(winner_amount),0) as winner_amount,
                    IFNULL($sqlSumAmount - $sqlSumComm - IFNULL(SUM(winner_amount),0),0) as profit_lose
                    "))
						->where('lotto_reward_type', $key->id)
						->where('lotto_type', $lottoType)
						->where('lotto_date', $result->result_date)
						->whereIn('numbers', [$result->run_up])
						->first();
					break;
				case 'rundown':
					$response[] = LottoNumber::select(DB::raw("
                    COUNT(*) as count_lotto,
                    ('$result->run_down') as lotto_number,
                    ('$key->description') as lotto_description,
                    numbers,
                    IFNULL(SUM(amount),0) as amount,
                    IFNULL(SUM(winner_amount),0) as winner_amount,
                    IFNULL($sqlSumAmount - $sqlSumComm - IFNULL(SUM(winner_amount),0),0) as profit_lose
                    "))
						->where('lotto_reward_type', $key->id)
						->where('lotto_type', $lottoType)
						->where('lotto_date', $result->result_date)
						->whereIn('numbers', [$result->run_down])
						->first();
					break;
				default:
					# code...
					break;
			}
		}
		return $response;
	}

	public function saveLottoReward($request)
	{
		extract($request);

		try {
			$userId = $_SESSION['users']['user_id'];
			$result = LottoResult::find($lottoResultId);
			$resRewardType = LottoRewardType::where('reward_group_id', $result->lottoType->reward_group_id)->get();
			foreach ($resRewardType as $key) {

				$resLottoNumReward = LottoNumber::where('lotto_reward_type', $key->id)
					->where('lotto_type', $result->lotto_type)
					->where('lotto_date', $result->result_date);
				switch ($key->reward_name) {
					case '3tong':
						$resLottoNumReward = $resLottoNumReward->whereIn('numbers', [$result->three_up]);
						break;
					case '3tod':
						$resLottoNumReward = $resLottoNumReward->whereIn('numbers', [$result->three_tod]);
						break;
					case '3down':
						$resLottoNumReward = $resLottoNumReward->whereIn('numbers', [$result->three_front, $result->three_back]);
						break;
					case '2up':
						$resLottoNumReward = $resLottoNumReward->whereIn('numbers', [$result->two_up]);
						break;
					case '2down':
						$resLottoNumReward = $resLottoNumReward->whereIn('numbers', [$result->two_down]);
						break;
					case 'runup':
						$resLottoNumReward = $resLottoNumReward->whereIn('numbers', [$result->run_up]);
						break;
					case 'rundown':
						$resLottoNumReward = $resLottoNumReward->whereIn('numbers', [$result->run_down]);
						break;

					default:
						# code...
						break;
				}
				$resLottoNumReward = $resLottoNumReward->get();
				foreach ($resLottoNumReward as $value) {
					$resFindLotNum = LottoNumber::find($value->id);
					$resFindLotNum->winner_flg = 1;
					$resFindLotNum->save();

					$userIdWinner = $resFindLotNum->user_id;
					$comm = $resFindLotNum->comm;
					$winnerAmount = $resFindLotNum->winner_amount + $comm;

					$lottoType = $resFindLotNum->lotto_type;

					/**=================credit-user=============================*/
					$findUserDeposit = Users::find($userIdWinner);
					$userBalance = $findUserDeposit->credit_balance + $winnerAmount + $comm;
					$findUserDeposit->credit_balance = $findUserDeposit->credit_balance + $winnerAmount + $comm;
					$findUserDeposit->save();

					LottoFinanceHistory::create([
						'user_id' => $userIdWinner,
						'lotto_type_id' => $lottoType,
						'trans_type' => 2,
						'trans_date' => date('Y-m-d H:i:s'),
						'withdraw' => 0,
						'deposit' => $winnerAmount,
						'balance' => $userBalance,
						'note' => 'ถูกเติมเครดิตจาก ระบบถูกรางวัล',
						'create_user' => $userId,
						'order_id' => $resFindLotNum->order_id,
						'sts' => 1
					]);
					/**=================End credit-user=============================*/

					LottoNumberDetail::where('data_id', $value->id)
						->update(['winner_flg' => 1]);


					LottoWinner::create([
						'member_id' => $value->user_id,
						'member_name' => null,
						'number' => $value->numbers,
						'name' => $key->reward_name,
						'deprive' => null,
						'description' => $key->description,
						'amount' => $value->amount,
						'reward' => $value->reward,
						'price' => $value->winner_amount,
						'lotto_type' => $value->lotto_type,
						'lotto_reward_type' => $value->lotto_reward_type,
						'member_log' => $userId,
						'user_add' => $userId,
						'date_time_add' => date('Y-m-d H:i:s'),
						'process_time' => date('Y-m-d H:i:s'),
						'flag' => 1,
						'lotto_result_id' => $lottoResultId,
						'round' => null,
						'date_time_closed' => $result->date_time_closed,
						'result_date' => $result->result_date,
						'time' => $result->time,
						'label' => 'general'
					]);
				}
			}

			/**===============credit user by lotto Lose Winner================== */
			$findUserLoseWinner = LottoNumber::select(DB::raw("user_id,order_id, SUM(comm) as comm"))
				->where('lotto_type', $result->lotto_type)
				->where('lotto_date', $result->result_date)
				->where('winner_flg', 0)
				->groupBy(['user_id', 'order_id'])->get();

			foreach ($findUserLoseWinner as $key => $value) {
				/**=================credit-user=============================*/
				$findUserDeposit = Users::find($value->user_id);
				$userBalance = $findUserDeposit->credit_balance + $value->comm;
				$findUserDeposit->credit_balance = $findUserDeposit->credit_balance + $value->comm;
				$findUserDeposit->save();

				LottoFinanceHistory::create([
					'user_id' => $value->user_id,
					'lotto_type_id' => $lottoType,
					'trans_type' => 2,
					'trans_date' => date('Y-m-d H:i:s'),
					'withdraw' => 0,
					'deposit' => $value->comm,
					'balance' => $userBalance,
					'note' => 'คืนเครดิตจาก ระบบถูกรางวัล',
					'create_user' => $userId,
					'order_id' => $value->order_id,
					'sts' => 1
				]);
				/**=================End credit-user=============================*/
			}
			/**===============End credit user by lotto Lose Winner================== */


			return json_encode(['status' => 'success']);
		} catch (\Throwable $th) {
			return json_encode(['status' => 'falid']);
		}



		return $response;
	}

	public function saveLottoRewardCli($lottoResultId)
	{

		try {
			$userId = 2;
			$result =  $this->lottoaward_model->querySql("SELECT * FROM tb_lotto_result t1 JOIN tb_lotto_type t2 ON t1.lotto_type = t2.id WHERE t1.id = ".$lottoResultId)->row();
			$txt = "";
			$txt .= "lotto_type:".$result->lotto_type;
			$txt .= "\nresult_date:".$result->result_date;

			$resRewardType = $this->lottoaward_model->getwhereall('tb_lotto_reward_type', 'reward_group_id', $result->reward_group_id);


			foreach ($resRewardType as $key) {
				$resLottoNumReward = $this->lottoaward_model->resLottoNumReward($key->id, $result->lotto_type, $result->result_date);

				$dataWinReward = [];
				foreach ($resLottoNumReward as $val){
    				$three_up = (strlen($result->three_up) > 3) ? explode(",", $result->three_up) : [$result->three_up];
    				$two_up = (strlen($result->two_up) > 2) ? explode(",", $result->two_up) : [$result->two_up];
    				$two_down = (strlen($result->two_down) > 2) ? explode(",", $result->two_down) : [$result->two_down];
    				$treetod = (strlen($result->three_tod) > 3) ? explode(",", $result->three_tod) : [$result->three_tod];
    				$three_front = (strlen($result->three_front) > 3) ? explode(",", $result->three_front) : [$result->three_front];
    				$three_back = (strlen($result->three_back) > 3) ? explode(",", $result->three_back) : [$result->three_back];
    				$threeDown = array_merge($three_front, $three_back);
    				$run_up = (strlen($result->run_up) > 1) ? explode(",", $result->run_up) : [$result->run_up];
    				$run_down = (strlen($result->run_down) > 1) ? explode(",", $result->run_down) : [$result->run_down];

				
    				if ($key->reward_name === '3tong' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $three_up)) {
							$dataWinReward[] = $val;
							$txt .= "3tong:".$val->numbers;
						}
					} else if ($key->reward_name === '3tod' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $treetod)) {
							$dataWinReward[] = $val;
							$txt .= "3tod:".$val->numbers;
						}
					} else if ($key->reward_name === '3down' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $threeDown)) {
							$dataWinReward[] = $val;
							$txt .= "3down:".$val->numbers;
						}
					} else if ($key->reward_name === '2up' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $two_up)) {
							$dataWinReward[] = $val;
							$txt .= "2up:".$val->numbers;
						}
					} else if ($key->reward_name === '2down' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $two_down)) {
							$dataWinReward[] = $val;
							$txt .= "2down:".$val->numbers;
						}
					} else if ($key->reward_name === 'runup' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $run_up)) {
							$dataWinReward[] = $val;
							$txt .= "runup:".$val->numbers;
						}
					} else if ($key->reward_name === 'rundown' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $run_down)) {
							$dataWinReward[] = $val;
							$txt .= "rundown:".$val->numbers;
						}
					} else {
					}
                    
    				
				}

				foreach ($dataWinReward as $value) {
					$resFindLotNum = LottoNumber::find($value->id);
					$resFindLotNum->winner_flg = 1;
					$resFindLotNum->save();

					$userIdWinner = $resFindLotNum->user_id;
					$comm = $resFindLotNum->comm;
					$winnerAmount = $resFindLotNum->winner_amount + $comm;

					/**=================credit-user=============================*/
					$findUserDeposit = Users::find($userIdWinner);
					$userBalance = $findUserDeposit->credit_balance + $winnerAmount + $comm;
					$findUserDeposit->credit_balance = $findUserDeposit->credit_balance + $winnerAmount + $comm;
					$findUserDeposit->save();

					LottoFinanceHistory::create([
						'user_id' => $userIdWinner,
						'lotto_type_id' => $result->lotto_type,
						'trans_type' => 2,
						'trans_date' => date('Y-m-d H:i:s'),
						'withdraw' => 0,
						'deposit' => $winnerAmount,
						'balance' => $userBalance,
						'note' => 'ถูกเติมเครดิตจาก ระบบถูกรางวัล',
						'create_user' => $userId,
						'order_id' => $resFindLotNum->order_id,
						'sts' => 1
					]);
					/**=================End credit-user=============================*/

					LottoWinner::create([
						'member_id' => $value->user_id,
						'member_name' => null,
						'number' => $value->numbers,
						'name' => $key->reward_name,
						'deprive' => null,
						'description' => $key->description,
						'amount' => $value->amount,
						'reward' => $value->reward,
						'price' => $value->winner_amount,
						'lotto_type' => $value->lotto_type,
						'lotto_reward_type' => $value->lotto_reward_type,
						'member_log' => $userId,
						'user_add' => $userId,
						'date_time_add' => date('Y-m-d H:i:s'),
						'process_time' => date('Y-m-d H:i:s'),
						'flag' => 1,
						'lotto_result_id' => $lottoResultId,
						'round' => null,
						'date_time_closed' => $result->date_time_closed,
						'result_date' => $result->result_date,
						'time' => $result->time,
						'label' => 'general'
					]);
				}
			}

			/**===============credit user by lotto Lose Winner================== */
			$findUserLoseWinner = LottoNumber::select(DB::raw("user_id,order_id, SUM(comm) as comm"))
				->where('lotto_type', $result->lotto_type)
				->where('lotto_date', $result->result_date)
				->where('winner_flg', 0)
				->groupBy(['user_id', 'order_id'])->get();

			foreach ($findUserLoseWinner as $key => $value) {
				/**=================credit-user=============================*/
				$findUserDeposit = Users::find($value->user_id);
				$userBalance = $findUserDeposit->credit_balance + $value->comm;
				$findUserDeposit->credit_balance = $findUserDeposit->credit_balance + $value->comm;
				$findUserDeposit->save();

				LottoFinanceHistory::create([
					'user_id' => $value->user_id,
					'lotto_type_id' => $result->lotto_type,
					'trans_type' => 2,
					'trans_date' => date('Y-m-d H:i:s'),
					'withdraw' => 0,
					'deposit' => $value->comm,
					'balance' => $userBalance,
					'note' => 'คืนเครดิตจาก ระบบถูกรางวัล',
					'create_user' => $userId,
					'order_id' => $value->order_id,
					'sts' => 1
				]);
				/**=================End credit-user=============================*/
			}
			/**===============End credit user by lotto Lose Winner================== */
        echo $txt.PHP_EOL;

			return (object)['status' => true];
		} catch (\Throwable $th) {
			return (object)['status' => false];
		}
	}

	public function saveLottoRewardCli2($lottoResultId)
	{

		try {
			$userId = 2;
			// $result = LottoResult::find($lottoResultId);tb_lotto_result
			$result =  $this->lottoaward_model->querySql("SELECT * FROM tb_lotto_result t1 JOIN tb_lotto_type t2 ON t1.lotto_type = t2.id WHERE t1.id = ".$lottoResultId)->row();
			$txt = "";
			$txt .= "lotto_type:".$result->lotto_type;
			$txt .= "\nresult_date:".$result->result_date;
			// $resRewardType = LottoRewardType::where('reward_group_id', $result->lottoType->reward_group_id)->get();
			///reward result;
// 			echo '<pre>';
				// print_r($result);
				// die;
			$resRewardType = $this->lottoaward_model->getwhereall('tb_lotto_reward_type', 'reward_group_id', $result->reward_group_id);
// 			print_r($resRewardType);die;

			foreach ($resRewardType as $key) {
				$resLottoNumReward = $this->lottoaward_model->resLottoNumReward($key->id, $result->lotto_type, $result->result_date);
				// print_r($key);die;
				$dataWinReward = [];
				foreach ($resLottoNumReward as $val){
    				$three_up = (strlen($result->three_up) > 3) ? explode(",", $result->three_up) : [$result->three_up];
    				$two_up = (strlen($result->two_up) > 2) ? explode(",", $result->two_up) : [$result->two_up];
    				$two_down = (strlen($result->two_down) > 2) ? explode(",", $result->two_down) : [$result->two_down];
    				$treetod = (strlen($result->three_tod) > 3) ? explode(",", $result->three_tod) : [$result->three_tod];
    				$three_front = (strlen($result->three_front) > 3) ? explode(",", $result->three_front) : [$result->three_front];
    				$three_back = (strlen($result->three_back) > 3) ? explode(",", $result->three_back) : [$result->three_back];
    				$threeDown = array_merge($three_front, $three_back);
    				$run_up = (strlen($result->run_up) > 1) ? explode(",", $result->run_up) : [$result->run_up];
    				$run_down = (strlen($result->run_down) > 1) ? explode(",", $result->run_down) : [$result->run_down];
    				// print_r($two_down);
    // 				if(in_array($val->numbers,$two_down)){
				// 	    $dataWinReward[] = $val;
				// 	}
				
    				if ($key->reward_name === '3tong' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $three_up)) {
							$dataWinReward[] = $val;
							$txt .= "3tong:".$val->numbers;
						}
					} else if ($key->reward_name === '3tod' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $treetod)) {
							$dataWinReward[] = $val;
							$txt .= "3tod:".$val->numbers;
						}
					} else if ($key->reward_name === '3down' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $threeDown)) {
							$dataWinReward[] = $val;
							$txt .= "3down:".$val->numbers;
						}
					} else if ($key->reward_name === '2up' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, [$result->two_up])) {
							$dataWinReward[] = $val;
							$txt .= "2up:".$val->numbers;
						}
					} else if ($key->reward_name === '2down' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, [$result->two_down])) {
							$dataWinReward[] = $val;
							$txt .= "2down:".$val->numbers;
						}
					} else if ($key->reward_name === 'runup' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $run_up)) {
							$dataWinReward[] = $val;
							$txt .= "runup:".$val->numbers;
						}
					} else if ($key->reward_name === 'rundown' && $key->id === $val->lotto_reward_type) {
						if (in_array($val->numbers, $run_down)) {
							$dataWinReward[] = $val;
							$txt .= "rundown:".$val->numbers;
						}
					} else {
					}
                    
    				
				}
				// print_r($dataWinReward);
				// die;
				// echo $key->id.PHP_EOL;
				
				// die;
				// $resLottoNumReward = LottoNumber::where('lotto_reward_type', $key->id)
				// 	->where('lotto_type', $result->lotto_type)
				// 	->where('flag', 1)
				// 	->where('lotto_date', $result->result_date);
				// $three_up = (strlen($result->three_up) > 3) ? explode(",", $result->three_up) : $result->three_up;
				// $two_up = (strlen($result->two_up) > 2) ? explode(",", $result->two_up) : $result->two_up;
				// $two_down = (strlen($result->two_down) > 2) ? explode(",", $result->two_down) : $result->two_down;
				// $treetod = (strlen($result->three_tod) > 3) ? explode(",", $result->three_tod) : [$result->three_tod];
				// $three_front = (strlen($result->three_front) > 3) ? explode(",", $result->three_front) : [$result->three_front];
				// $three_back = (strlen($result->three_back) > 3) ? explode(",", $result->three_back) : [$result->three_back];
				// $threeDown = array_merge($three_front, $three_back);
				// $run_up = (strlen($result->run_up) > 1) ? explode(",", $result->run_up) : [$result->run_up];
				// $run_down = (strlen($result->run_down) > 1) ? explode(",", $result->run_down) : [$result->run_down];

				// switch ($key->reward_name) {
				// 	case '3tong':
				// 		$resLottoNumReward = $resLottoNumReward->whereIn('numbers', $three_up);
				// 		break;
				// 	case '3tod':
				// 		$resLottoNumReward = $resLottoNumReward->whereIn('numbers', $treetod);
				// 		break;
				// 	case '3down':
				// 		$resLottoNumReward = $resLottoNumReward->whereIn('numbers', $threeDown);
				// 		break;
				// 	case '2up':
				// 		$resLottoNumReward = $resLottoNumReward->whereIn('numbers', $two_up);
				// 		break;
				// 	case '2down':
				// 		$resLottoNumReward = $resLottoNumReward->whereIn('numbers', $two_down);
				// 		break;
				// 	case 'runup':
				// 		$resLottoNumReward = $resLottoNumReward->whereIn('numbers', $run_up);
				// 		break;
				// 	case 'rundown':
				// 		$resLottoNumReward = $resLottoNumReward->whereIn('numbers', $run_down);
				// 		break;

				// 	default:
				// 		# code...
				// 		break;
				// }
				// $resLottoNumReward = $resLottoNumReward->get();

				foreach ($dataWinReward as $value) {
					$resFindLotNum = LottoNumber::find($value->id);
					$resFindLotNum->winner_flg = 1;
					$resFindLotNum->save();

					$userIdWinner = $resFindLotNum->user_id;
					$comm = $resFindLotNum->comm;
					$winnerAmount = $resFindLotNum->winner_amount + $comm;

					$lottoType = $resFindLotNum->lotto_type;

					/**=================credit-user=============================*/
					$findUserDeposit = Users::find($userIdWinner);
					$userBalance = $findUserDeposit->credit_balance + $winnerAmount + $comm;
					$findUserDeposit->credit_balance = $findUserDeposit->credit_balance + $winnerAmount + $comm;
					$findUserDeposit->save();

					LottoFinanceHistory::create([
						'user_id' => $userIdWinner,
						'lotto_type_id' => $result->lotto_type,
						'trans_type' => 2,
						'trans_date' => date('Y-m-d H:i:s'),
						'withdraw' => 0,
						'deposit' => $winnerAmount,
						'balance' => $userBalance,
						'note' => 'ถูกเติมเครดิตจาก ระบบถูกรางวัล',
						'create_user' => $userId,
						'order_id' => $resFindLotNum->order_id,
						'sts' => 1
					]);
					/**=================End credit-user=============================*/

					LottoWinner::create([
						'member_id' => $value->user_id,
						'member_name' => null,
						'number' => $value->numbers,
						'name' => $key->reward_name,
						'deprive' => null,
						'description' => $key->description,
						'amount' => $value->amount,
						'reward' => $value->reward,
						'price' => $value->winner_amount,
						'lotto_type' => $value->lotto_type,
						'lotto_reward_type' => $value->lotto_reward_type,
						'member_log' => $userId,
						'user_add' => $userId,
						'date_time_add' => date('Y-m-d H:i:s'),
						'process_time' => date('Y-m-d H:i:s'),
						'flag' => 1,
						'lotto_result_id' => $lottoResultId,
						'round' => null,
						'date_time_closed' => $result->date_time_closed,
						'result_date' => $result->result_date,
						'time' => $result->time,
						'label' => 'general'
					]);
				}
			}
// 			print_r($dataWinReward);
// 			die;

			/**===============credit user by lotto Lose Winner================== */
			$findUserLoseWinner = LottoNumber::select(DB::raw("user_id,order_id, SUM(comm) as comm"))
				->where('lotto_type', $result->lotto_type)
				->where('lotto_date', $result->result_date)
				->where('winner_flg', 0)
				->groupBy(['user_id', 'order_id'])->get();

			foreach ($findUserLoseWinner as $key => $value) {
				/**=================credit-user=============================*/
				$findUserDeposit = Users::find($value->user_id);
				$userBalance = $findUserDeposit->credit_balance + $value->comm;
				$findUserDeposit->credit_balance = $findUserDeposit->credit_balance + $value->comm;
				$findUserDeposit->save();

				LottoFinanceHistory::create([
					'user_id' => $value->user_id,
					'lotto_type_id' => $result->lotto_type,
					'trans_type' => 2,
					'trans_date' => date('Y-m-d H:i:s'),
					'withdraw' => 0,
					'deposit' => $value->comm,
					'balance' => $userBalance,
					'note' => 'คืนเครดิตจาก ระบบถูกรางวัล',
					'create_user' => $userId,
					'order_id' => $value->order_id,
					'sts' => 1
				]);
				/**=================End credit-user=============================*/
			}
			/**===============End credit user by lotto Lose Winner================== */
        echo $txt.PHP_EOL;

			return (object)['status' => true];
		} catch (\Throwable $th) {
			return (object)['status' => false];
		}
		// return $response;
	}

	public function calNumberpredict($request)
	{
		extract($request);
		$resLott = LottoType::find($lottoType);
		$response = [];
		$lotN0 = '0' . $lottoNumber;
		$lotN1 = '1' . $lottoNumber;
		$lotN2 = '2' . $lottoNumber;
		$lotN3 = '3' . $lottoNumber;
		$lotN4 = '4' . $lottoNumber;
		$lotN5 = '5' . $lottoNumber;
		$lotN6 = '6' . $lottoNumber;
		$lotN7 = '7' . $lottoNumber;
		$lotN8 = '8' . $lottoNumber;
		$lotN9 = '9' . $lottoNumber;
		$strNmberWhereIn = "'$lotN0',
        '$lotN1',
        '$lotN2',
        '$lotN3',
        '$lotN4',
        '$lotN5',
        '$lotN6',
        '$lotN7',
        '$lotN8',
        '$lotN9'
        ";
		$lottoNumberArr = [];
		$lottoNumberArr[] = '0' . $lottoNumber;
		$lottoNumberArr[] = '1' . $lottoNumber;
		$lottoNumberArr[] = '2' . $lottoNumber;
		$lottoNumberArr[] = '3' . $lottoNumber;
		$lottoNumberArr[] = '4' . $lottoNumber;
		$lottoNumberArr[] = '5' . $lottoNumber;
		$lottoNumberArr[] = '6' . $lottoNumber;
		$lottoNumberArr[] = '7' . $lottoNumber;
		$lottoNumberArr[] = '8' . $lottoNumber;
		$lottoNumberArr[] = '9' . $lottoNumber;

		/**==================== Start lotto_summary ================================= */

		$sqlDefaultSum3Up = "(SELECT :field_sum FROM tb_lotto_number_data t1
                        INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                        WHERE t1.lotto_type = '$lottoType'
                        AND t1.lotto_date = '$resLott->lotto_date'
                        AND t2.reward_name = '3tong'
                        AND t1.numbers IN ($strNmberWhereIn)
                    )";
		$sqlSum3Up = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum3Up);
		$sqlComm3Up = str_replace(":field_sum", "IFNULL(SUM(t1.amount*(t1.comm/100)),0)", $sqlDefaultSum3Up);

		$sqlDefaultSum3Down = "(SELECT :field_sum FROM tb_lotto_number_data t1
                        INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                        WHERE t1.lotto_type = '$lottoType'
                        AND t1.lotto_date = '$resLott->lotto_date'
                        AND t2.reward_name = '3down'
                        AND t1.numbers IN ($strNmberWhereIn)
                    )";
		$sqlSum3Down = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum3Down);
		$sqlComm3Down = str_replace(":field_sum", "IFNULL(SUM(t1.amount*(t1.comm/100)),0)", $sqlDefaultSum3Down);



		$sqlDefaultSum3Tod = "(SELECT :field_sum FROM tb_lotto_number_data t1
                        INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                        WHERE t1.lotto_type = '$lottoType'
                        AND t1.lotto_date = '$resLott->lotto_date'
                        AND t2.reward_name = '3tod'
                        AND t1.numbers IN ($strNmberWhereIn)
                       )";
		$sqlSum3Tod = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum3Tod);
		$sqlComm3Tod = str_replace(":field_sum", "IFNULL(SUM(t1.amount*(t1.comm/100)),0)", $sqlDefaultSum3Tod);

		$sqlDefaultSum2Up = "(SELECT :field_sum FROM tb_lotto_number_data t1
                        INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                        WHERE t1.lotto_type = '$lottoType'
                        AND t1.lotto_date = '$resLott->lotto_date'
                        AND t2.reward_name = '2up'
                        AND t1.numbers IN ($lottoNumber)
                    )";
		$sqlSum2Up = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum2Up);
		$sqlComm2Up = str_replace(":field_sum", "IFNULL(SUM(t1.amount*(t1.comm/100)),0)", $sqlDefaultSum2Up);

		$sqlDefaultSum2Down = "(SELECT :field_sum FROM tb_lotto_number_data t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = '2down'
                AND t1.numbers IN ($lottoNumber)
            )";
		$sqlSum2Down = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum2Down);
		$sqlComm2Down = str_replace(":field_sum", "IFNULL(SUM(t1.amount*(t1.comm/100)),0)", $sqlDefaultSum2Down);


		$sqlDefaultSumRunUp = "(SELECT :field_sum FROM tb_lotto_number_data t1
                        INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                        WHERE t1.lotto_type = '$lottoType'
                        AND t1.lotto_date = '$resLott->lotto_date'
                        AND t2.reward_name = 'runup'
                        AND t1.numbers IN ($lottoNumber[1])
                    )";
		$sqlSumRunUp = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSumRunUp);
		$sqlCommRunUp = str_replace(":field_sum", "IFNULL(SUM(t1.amount*(t1.comm/100)),0)", $sqlDefaultSumRunUp);

		$sqlDefaultSumRunDown = "(SELECT :field_sum FROM tb_lotto_number_data t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = 'runup'
                AND t1.numbers IN ($lottoNumber[1])
            )";
		$sqlSumRunDown = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSumRunDown);
		$sqlCommRunDown = str_replace(":field_sum", "IFNULL(SUM(t1.amount*(t1.comm/100)),0)", $sqlDefaultSumRunDown);


		$sqlSumAmountAll = "IFNULL(SUM(tb_lotto_number_data.amount),0)";
		$sqlSumCommAll = "IFNULL(SUM(tb_lotto_number_data.amount*(tb_lotto_number_data.comm/100)),0)";
		$sqlSumSummaryAll = "($sqlSumAmountAll-$sqlSumCommAll)";

		if ($lottoCategory == 'up') {
			$resSumaryLottoNumber = LottoNumberDetail::select(DB::raw("
            $sqlSumAmountAll as amount,
            $sqlSumCommAll as comm,
            $sqlSumSummaryAll as summary,
            $sqlSum3Up as amount_3tong,
            $sqlSum3Tod as amount_3tod,
            $sqlSum2Up as amount_2up,
            $sqlSumRunUp as amount_runup,
            $sqlComm3Up as comm_3tong,
            $sqlComm3Tod as comm_3tod,
            $sqlComm2Up as comm_2up,
            $sqlCommRunUp as comm_runup,
            ($sqlSum3Up-$sqlComm3Up) as summary_3tong,
            ($sqlSum3Tod-$sqlComm3Tod) as summary_3tod,
            ($sqlSum2Up-$sqlComm2Up) as summary_2up,
            ($sqlSumRunUp-$sqlCommRunUp) as summary_runup
            "));
		} else if ($lottoCategory == 'down') {
			$resSumaryLottoNumber = LottoNumberDetail::select(DB::raw("
            $sqlSumAmountAll as amount,
            $sqlSumCommAll as comm,
            $sqlSumSummaryAll as summary,
            $sqlSum3Down as amount_3down,
            $sqlSum2Down as amount_2down,
            $sqlSumRunDown as amount_rundown,
            $sqlComm3Down as comm_3down,
            $sqlComm2Down as comm_2down,
            $sqlCommRunDown as comm_rundown,
            ($sqlSum3Down-$sqlComm3Down) as summary_3down,
            ($sqlSum2Down-$sqlComm2Down) as summary_2down,
            ($sqlSumRunDown-$sqlCommRunDown) as summary_rundown
            "));
		}

		$resSumaryLottoNumber = $resSumaryLottoNumber->join('tb_lotto_reward_type', 'tb_lotto_number_data.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
			->where('tb_lotto_number_data.lotto_type', $lottoType)
			->where('tb_lotto_number_data.lotto_date', $resLott->lotto_date)
			->where('tb_lotto_number_data.flag', '1')
			->whereIn('tb_lotto_number_data.numbers', $lottoNumberArr);
		$resSumaryLottoNumber = $resSumaryLottoNumber->first();
		$response['lotto_summary'] = $resSumaryLottoNumber;

		/**==================== End lotto_summary ================================= */

		/**==================== Start lotto_list ================================= */
		foreach ($lottoNumberArr as $key => $value) {
			$sumAmountAll = "(SELECT IFNULL(SUM(amount),0) FROM tb_lotto_number_data 
            WHERE lotto_type = '$lottoType'
            AND lotto_date = '$resLott->lotto_date'
            )";
			$sumWinnerAmount3Up = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_data t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '3tong'
            AND t1.numbers = '$value'
            )";

			$sumWinnerAmount3Down = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_data t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '3down'
            AND t1.numbers = '$value'
            )";

			$sumWinnerAmount3Tod = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_data t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '3tod'
            AND t1.numbers = '$value'
            )";

			$sumWinnerAmount2Up = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_data t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '2up'
            AND t1.numbers = '$lottoNumber'
            )";

			$sumWinnerAmount2Down = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_data t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '2down'
            AND t1.numbers = '$lottoNumber'
            )";

			$sumWinnerAmountRunUp = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_data t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = 'runup'
            AND t1.numbers = '$lottoNumber[1]'
            )";

			$sumWinnerAmountRunDown = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_data t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = 'rundown'
            AND t1.numbers = '$lottoNumber[1]'
            )";

			if ($lottoCategory == 'up') {
				$response['lotto_list'][] = LottoNumberDetail::select(DB::raw("
                ('$value') as lotto_3number,
                ('$lottoNumber') as lotto_2number,
                $sumWinnerAmount3Up as amount_3up,
                $sumAmountAll - $sumWinnerAmount3Up as profit_lose_3up,
                $sumWinnerAmount3Tod as amount_3tod,
                $sumAmountAll - $sumWinnerAmount3Tod as profit_lose_3tod,
                $sumWinnerAmount2Up as amount_2up,
                $sumAmountAll - $sumWinnerAmount2Up as profit_lose_2up,
                $sumWinnerAmountRunUp as amount_runup,
                $sumAmountAll - $sumWinnerAmount2Up as profit_lose_runup,
                ($sumWinnerAmount3Up+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp) as amount_winner,
                ($resSumaryLottoNumber->amount - ($sumWinnerAmount3Up+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp)) as profit_lost,
                IFNULL(($resSumaryLottoNumber->amount - ($sumWinnerAmount3Up+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp)/$resSumaryLottoNumber->amount),0) as profit_lost_persent
                "))
					->where('tb_lotto_number_data.lotto_type', $lottoType)
					->where('tb_lotto_number_data.lotto_date', $resLott->lotto_date)
					->where('flag', '1')
					->first();
			} else {
				$response['lotto_list'][] = LottoNumberDetail::select(DB::raw("
                ('$value') as lotto_3number,
                ('$lottoNumber') as lotto_2number,
                $sumWinnerAmount3Down as amount_3down,
                $sumAmountAll - $sumWinnerAmount3Down as profit_lose_3down,
                $sumWinnerAmount2Down as amount_2down,
                $sumAmountAll - $sumWinnerAmount2Down as profit_lose_2down,
                $sumWinnerAmountRunDown as amount_rundown,
                $sumAmountAll - $sumWinnerAmount2Down as profit_lose_rundown,
                ($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown) as amount_winner,
                ($resSumaryLottoNumber->amount - ($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown)) as profit_lost,
                IFNULL(($resSumaryLottoNumber->amount - ($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown)/$resSumaryLottoNumber->amount),0) as profit_lost_persent
                "))
					->where('tb_lotto_number_data.lotto_type', $lottoType)
					->where('tb_lotto_number_data.lotto_date', $resLott->lotto_date)
					->where('flag', '1')
					->first();
			}
		}

		/**==================== End lotto_list ================================= */
		return $response;
	}

	public function calNumberpredict2($request)
	{
		extract($request);
		$userId = $_SESSION['users']['user_id'];
		$resLott = LottoType::find($lottoType);
		$response = [];
		$lotN0 = '0' . $lottoNumber;
		$lotN1 = '1' . $lottoNumber;
		$lotN2 = '2' . $lottoNumber;
		$lotN3 = '3' . $lottoNumber;
		$lotN4 = '4' . $lottoNumber;
		$lotN5 = '5' . $lottoNumber;
		$lotN6 = '6' . $lottoNumber;
		$lotN7 = '7' . $lottoNumber;
		$lotN8 = '8' . $lottoNumber;
		$lotN9 = '9' . $lottoNumber;
		$strNmberWhereIn = "'$lotN0',
        '$lotN1',
        '$lotN2',
        '$lotN3',
        '$lotN4',
        '$lotN5',
        '$lotN6',
        '$lotN7',
        '$lotN8',
        '$lotN9'
        ";
		$lottoNumberArr = [];
		$lottoNumberArr[] = $lotN0;
		$lottoNumberArr[] = $lotN1;
		$lottoNumberArr[] = $lotN2;
		$lottoNumberArr[] = $lotN3;
		$lottoNumberArr[] = $lotN4;
		$lottoNumberArr[] = $lotN5;
		$lottoNumberArr[] = $lotN6;
		$lottoNumberArr[] = $lotN7;
		$lottoNumberArr[] = $lotN8;
		$lottoNumberArr[] = $lotN9;

		$lotTodStr0 = $this->genLottoNumberTodCommaArr($lotN0);
		$lotTodStr1 = $this->genLottoNumberTodCommaArr($lotN1);
		$lotTodStr2 = $this->genLottoNumberTodCommaArr($lotN2);
		$lotTodStr3 = $this->genLottoNumberTodCommaArr($lotN3);
		$lotTodStr4 = $this->genLottoNumberTodCommaArr($lotN4);
		$lotTodStr5 = $this->genLottoNumberTodCommaArr($lotN5);
		$lotTodStr6 = $this->genLottoNumberTodCommaArr($lotN6);
		$lotTodStr7 = $this->genLottoNumberTodCommaArr($lotN7);
		$lotTodStr8 = $this->genLottoNumberTodCommaArr($lotN8);
		$lotTodStr9 = $this->genLottoNumberTodCommaArr($lotN9);

		$strNumberTod = $lotTodStr0 . ',' . $lotTodStr1 . ',' . $lotTodStr2 . ',' . $lotTodStr3 . ',' . $lotTodStr4 . ',' . $lotTodStr5 . ',' . $lotTodStr6 . ',' . $lotTodStr7 . ',' . $lotTodStr8 . ',' . $lotTodStr9;

		/**==================== Start lotto_summary ================================= */
		$sqlSumAmountAll = "IFNULL(SUM(tb_lotto_number_dtl.amount),0)";
		$sqlSumReceivedAll = "IFNULL(SUM(tb_lotto_number_dtl.received),0)";
		$sqlSumWinnerAmountAll = "IFNULL(SUM(tb_lotto_number_dtl.winner_amount),0)";
		$sqlSumCommAll = "IFNULL(SUM(tb_lotto_number_dtl.comm),0)";
		$sqlSumSummaryAll = "($sqlSumAmountAll+$sqlSumCommAll)";

		$sqlDefaultSum3Up = "(SELECT :field_sum FROM tb_lotto_number_dtl t1
                                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                                WHERE t1.lotto_type = '$lottoType'
                                AND t1.lotto_date = '$resLott->lotto_date'
                                AND t2.reward_name = '3tong'
                                AND t1.numbers IN ($strNmberWhereIn)
                                AND t1.user_id = '$userId'
                            )";
		$sqlSum3Up = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum3Up);
		$sqlComm3Up = str_replace(":field_sum", "IFNULL(SUM(t1.comm),0)", $sqlDefaultSum3Up);
		$sqlWinner3Up = str_replace(":field_sum", "IFNULL(SUM(t1.winner_amount),0)", $sqlDefaultSum3Up);


		$sqlDefaultSum3Tod = "(SELECT :field_sum FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '3tod'
            AND t1.numbers IN ($strNumberTod)
            AND t1.user_id = '$userId'
           )";
		$sqlSum3Tod = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum3Tod);
		$sqlComm3Tod = str_replace(":field_sum", "IFNULL(SUM(t1.comm),0)", $sqlDefaultSum3Tod);
		$sqlWinner3Tod = str_replace(":field_sum", "IFNULL(SUM(t1.winner_amount),0)", $sqlDefaultSum3Tod);

		$sqlDefaultSum2Up = "(SELECT :field_sum FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = '2up'
                AND t1.numbers IN ($lottoNumber)
                AND t1.user_id = '$userId'
            )";
		$sqlSum2Up = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum2Up);
		$sqlComm2Up = str_replace(":field_sum", "IFNULL(SUM(t1.comm),0)", $sqlDefaultSum2Up);
		$sqlWinner2Up = str_replace(":field_sum", "IFNULL(SUM(t1.winner_amount),0)", $sqlDefaultSum2Up);

		$sqlDefaultSum2Down = "(SELECT :field_sum FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '2down'
            AND t1.numbers IN ($lottoNumber)
            AND t1.user_id = '$userId'
        )";
		$sqlSum2Down = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSum2Down);
		$sqlComm2Down = str_replace(":field_sum", "IFNULL(SUM(t1.comm),0)", $sqlDefaultSum2Down);
		$sqlWinner2Down = str_replace(":field_sum", "IFNULL(SUM(t1.winner_amount),0)", $sqlDefaultSum2Down);


		$sqlDefaultSumRunUp = "(SELECT :field_sum FROM tb_lotto_number_dtl t1
                    INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                    WHERE t1.lotto_type = '$lottoType'
                    AND t1.lotto_date = '$resLott->lotto_date'
                    AND t2.reward_name = 'runup'
                    AND t1.numbers IN ($lottoNumber[1])
                    AND t1.user_id = '$userId'
                )";
		$sqlSumRunUp = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSumRunUp);
		$sqlCommRunUp = str_replace(":field_sum", "IFNULL(SUM(t1.comm),0)", $sqlDefaultSumRunUp);
		$sqlWinnerRunUp = str_replace(":field_sum", "IFNULL(SUM(t1.winner_amount),0)", $sqlDefaultSumRunUp);

		$sqlDefaultSumRunDown = "(SELECT :field_sum FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = 'runup'
            AND t1.numbers IN ($lottoNumber[1])
            AND t1.user_id = '$userId'
        )";
		$sqlSumRunDown = str_replace(":field_sum", "IFNULL(SUM(t1.amount),0)", $sqlDefaultSumRunDown);
		$sqlCommRunDown = str_replace(":field_sum", "IFNULL(SUM(t1.comm),0)", $sqlDefaultSumRunDown);



		if ($lottoCategory == 'up') {
			$resSumaryLottoNumber = LottoNumberDetail::select(DB::raw("
            $sqlSumAmountAll as amount,
            $sqlSumReceivedAll as received,
            $sqlSumCommAll as comm,
            $sqlSumSummaryAll as summary,
            $sqlSum3Up as amount_3tong,
            $sqlSum3Tod as amount_3tod,
            $sqlSum2Up as amount_2up,
            $sqlSumRunUp as amount_runup,
            $sqlComm3Up as comm_3tong,
            $sqlComm3Tod as comm_3tod,
            $sqlComm2Up as comm_2up,
            $sqlCommRunUp as comm_runup,
            $sqlWinner3Up as winner_3tong,
            ($sqlSum3Up+$sqlComm3Up)+$sqlWinner3Up as profit_lose_3tong,
            IFNULL((($sqlSum3Up+$sqlComm3Up)+$sqlWinner3Up)/($sqlSum3Up+$sqlComm3Up),0) as persen_profit_lose_3tong,
            $sqlWinner3Tod as winner_3tod,
            ($sqlSum3Tod+$sqlComm3Tod)+$sqlWinner3Tod as profit_lose_3tod,
            IFNULL((($sqlSum3Tod+$sqlComm3Tod)+$sqlWinner3Tod)/($sqlSum3Tod+$sqlComm3Tod),0) as persen_profit_lose_3tod,
            $sqlWinner2Up as winner_2up,
            ($sqlSum2Up+$sqlComm2Up)+$sqlWinner2Up as profit_lose_2up,
            IFNULL((($sqlSum2Up+$sqlComm2Up)+$sqlWinner2Up)/($sqlSum2Up+$sqlComm2Up),0) as persen_profit_lose_2up,
            $sqlWinnerRunUp as winner_runup,
            ($sqlSumRunUp+$sqlCommRunUp)+$sqlWinnerRunUp as profit_lose_runup,
            IFNULL((($sqlSumRunUp+$sqlCommRunUp)+$sqlWinnerRunUp)/($sqlSumRunUp+$sqlCommRunUp),0) as persen_profit_lose_runup,
            ($sqlSum3Up+$sqlComm3Up) as summary_3tong,
            ($sqlSum3Tod+$sqlComm3Tod) as summary_3tod,
            ($sqlSum2Up+$sqlComm2Up) as summary_2up,
            ($sqlSumRunUp+$sqlCommRunUp) as summary_runup,
            $sqlSumWinnerAmountAll as winner_amount,
            ($sqlSumSummaryAll+$sqlSumWinnerAmountAll) as profit_lose,
            IFNULL(($sqlSumSummaryAll+$sqlSumWinnerAmountAll)/$sqlSumSummaryAll,0) as persen_profit_lose
            "));

			$resSumaryLottoNumber = $resSumaryLottoNumber->whereRaw('tb_lotto_reward_type.reward_name', '3tong')
				->orWhere('tb_lotto_reward_type.reward_name', '3tod')
				->orWhere('tb_lotto_reward_type.reward_name', '2up')
				->orWhere('tb_lotto_reward_type.reward_name', 'runup')
				->whereRaw("IF(tb_lotto_reward_type.reward_name = '3tong',tb_lotto_number_dtl.numbers IN($strNmberWhereIn),1=1)")
				->whereRaw("IF(tb_lotto_reward_type.reward_name = '3tod',tb_lotto_number_dtl.numbers IN($strNumberTod),1=1)")
				->whereRaw("IF(tb_lotto_reward_type.reward_name = '2up',tb_lotto_number_dtl.numbers IN($lottoNumber),1=1)")
				->whereRaw("IF(tb_lotto_reward_type.reward_name = 'runup',tb_lotto_number_dtl.numbers IN($lottoNumber[1]),1=1)");
		} else if ($lottoCategory == 'down') {
			$resSumaryLottoNumber = LottoNumberDetail::select(DB::raw("
            $sqlSumAmountAll as amount,
            $sqlSumCommAll as comm,
            $sqlSumSummaryAll as summary,
            $sqlSum3Down as amount_3down,
            $sqlSum2Down as amount_2down,
            $sqlSumRunDown as amount_rundown,
            $sqlComm3Down as comm_3down,
            $sqlComm2Down as comm_2down,
            $sqlCommRunDown as comm_rundown,
            ($sqlSum3Down+$sqlComm3Down) as summary_3down,
            ($sqlSum2Down+$sqlComm2Down) as summary_2down,
            ($sqlSumRunDown+$sqlCommRunDown) as summary_rundown,
            $sqlSumWinnerAmountAll as winner_amount,
            ($sqlSumSummaryAll-$sqlSumWinnerAmountAll) as profit_lose,
            ($sqlSumSummaryAll-$sqlSumWinnerAmountAll)/$sqlSumSummaryAll as persen_profit_lose
            "));

			$resSumaryLottoNumber = $resSumaryLottoNumber->orWhere('tb_lotto_reward_type.reward_name', '3down')
				->orWhere('tb_lotto_reward_type.reward_name', '2down')
				->orWhere('tb_lotto_reward_type.reward_name', 'rundown');
		}

		$resSumaryLottoNumber = $resSumaryLottoNumber->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
			->where('tb_lotto_number_dtl.lotto_type', $lottoType)
			->where('tb_lotto_number_dtl.lotto_date', $resLott->lotto_date)
			->where('tb_lotto_number_dtl.flag', '1')
			->where('tb_lotto_number_dtl.user_id', $userId);
		$resSumaryLottoNumberSql =  $resSumaryLottoNumber;
		$resSumaryLottoNumberSql = $resSumaryLottoNumberSql->toSql();
		$resSumaryLottoNumber = $resSumaryLottoNumber->first();
		$response['lotto_summary'] = $resSumaryLottoNumber;
		$response['lotto_summary_sql'] = $resSumaryLottoNumberSql;
		/**==================== End lotto_summary ================================= */

		/**==================== Start lotto_list ================================= */
		foreach ($lottoNumberArr as $key => $value) {
			$sumAmountAll = "(SELECT IFNULL(SUM(amount),0) FROM tb_lotto_number_dtl 
            WHERE lotto_type = '$lottoType'
            AND lotto_date = '$resLott->lotto_date'
            AND tb_lotto_number_dtl.user_id = '$userId'
            )";
			$sumWinnerAmount3Up = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '3tong'
            AND t1.numbers = '$value'
            AND t1.user_id = '$userId'
            )";

			$sumWinnerAmount3Down = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '3down'
            AND t1.numbers = '$value'
            AND t1.user_id = '$userId'
            )";

			$strTod = $this->genLottoNumberTodCommaArr($value);

			$sumWinnerAmount3Tod = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '3tod'
            AND t1.numbers IN ($strTod)
            AND t1.user_id = '$userId'
            )";

			$sumWinnerAmount2Up = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '2up'
            AND t1.numbers = '$lottoNumber'
            AND t1.user_id = '$userId'
            )";

			$sumWinnerAmount2Down = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = '2down'
            AND t1.numbers = '$lottoNumber'
            AND t1.user_id = '$userId'
            )";

			$sumWinnerAmountRunUp = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = 'runup'
            AND t1.numbers = '$lottoNumber[1]'
            AND t1.user_id = '$userId'
            )";

			$sumWinnerAmountRunDown = "(SELECT 
            IFNULL(SUM(t1.winner_amount),0) 
            FROM tb_lotto_number_dtl t1
            INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
            WHERE t1.lotto_type = '$lottoType'
            AND t1.lotto_date = '$resLott->lotto_date'
            AND t2.reward_name = 'rundown'
            AND t1.numbers = '$lottoNumber[1]'
            AND t1.user_id = '$userId'
            )";

			if ($lottoCategory == 'up') {
				$response['lotto_list'][] = LottoNumberDetail::select(DB::raw("
                ('$value') as lotto_3number,
                ('$lottoNumber') as lotto_2number,
                $sumWinnerAmount3Up as amount_3up,
                $sumAmountAll - $sumWinnerAmount3Up as profit_lose_3up,
                $sumWinnerAmount3Tod as amount_3tod,
                $sumAmountAll - $sumWinnerAmount3Tod as profit_lose_3tod,
                $sumWinnerAmount2Up as amount_2up,
                $sumAmountAll - $sumWinnerAmount2Up as profit_lose_2up,
                $sumWinnerAmountRunUp as amount_runup,
                $sumAmountAll - $sumWinnerAmount2Up as profit_lose_runup,
                ($sumWinnerAmount3Up+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp) as amount_winner,
                ($resSumaryLottoNumber->amount - ($sumWinnerAmount3Up+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp)) as profit_lost,
                IFNULL(($resSumaryLottoNumber->amount - ($sumWinnerAmount3Up+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp)/$resSumaryLottoNumber->amount),0) as profit_lost_persent
                "))
					->where('tb_lotto_number_dtl.lotto_type', $lottoType)
					->where('tb_lotto_number_dtl.lotto_date', $resLott->lotto_date)
					->where('tb_lotto_number_dtl.user_id', $userId)
					->where('flag', '1')
					->first();
			} else {
				$response['lotto_list'][] = LottoNumberDetail::select(DB::raw("
                ('$value') as lotto_3number,
                ('$lottoNumber') as lotto_2number,
                $sumWinnerAmount3Down as amount_3down,
                $sumAmountAll - $sumWinnerAmount3Down as profit_lose_3down,
                $sumWinnerAmount2Down as amount_2down,
                $sumAmountAll - $sumWinnerAmount2Down as profit_lose_2down,
                $sumWinnerAmountRunDown as amount_rundown,
                $sumAmountAll - $sumWinnerAmount2Down as profit_lose_rundown,
                ($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown) as amount_winner,
                ($resSumaryLottoNumber->amount - ($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown)) as profit_lost,
                IFNULL(($resSumaryLottoNumber->amount - ($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown)/$resSumaryLottoNumber->amount),0) as profit_lost_persent
                "))
					->where('tb_lotto_number_dtl.lotto_type', $lottoType)
					->where('tb_lotto_number_dtl.lotto_date', $resLott->lotto_date)
					->where('tb_lotto_number_dtl.user_id', $userId)
					->where('flag', '1')
					->first();
			}
		}

		/**==================== End lotto_list ================================= */

		return $response;
	}

	public function calNumberpredict3($request)
	{
		extract($request);
		$userId = $_SESSION['users']['user_id'];
		$resLott = LottoType::find($lottoType);
		$response = [];
		$lotN0 = '0' . $lottoNumber;
		$lotN1 = '1' . $lottoNumber;
		$lotN2 = '2' . $lottoNumber;
		$lotN3 = '3' . $lottoNumber;
		$lotN4 = '4' . $lottoNumber;
		$lotN5 = '5' . $lottoNumber;
		$lotN6 = '6' . $lottoNumber;
		$lotN7 = '7' . $lottoNumber;
		$lotN8 = '8' . $lottoNumber;
		$lotN9 = '9' . $lottoNumber;
		$strNmberWhereIn = "'$lotN0',
        '$lotN1',
        '$lotN2',
        '$lotN3',
        '$lotN4',
        '$lotN5',
        '$lotN6',
        '$lotN7',
        '$lotN8',
        '$lotN9'
        ";
		$lottoNumberArr = [];
		$lottoNumberArr[] = $lotN0;
		$lottoNumberArr[] = $lotN1;
		$lottoNumberArr[] = $lotN2;
		$lottoNumberArr[] = $lotN3;
		$lottoNumberArr[] = $lotN4;
		$lottoNumberArr[] = $lotN5;
		$lottoNumberArr[] = $lotN6;
		$lottoNumberArr[] = $lotN7;
		$lottoNumberArr[] = $lotN8;
		$lottoNumberArr[] = $lotN9;

		$lotTodStr0 = $this->genLottoNumberTodCommaArr($lotN0);
		$lotTodStr1 = $this->genLottoNumberTodCommaArr($lotN1);
		$lotTodStr2 = $this->genLottoNumberTodCommaArr($lotN2);
		$lotTodStr3 = $this->genLottoNumberTodCommaArr($lotN3);
		$lotTodStr4 = $this->genLottoNumberTodCommaArr($lotN4);
		$lotTodStr5 = $this->genLottoNumberTodCommaArr($lotN5);
		$lotTodStr6 = $this->genLottoNumberTodCommaArr($lotN6);
		$lotTodStr7 = $this->genLottoNumberTodCommaArr($lotN7);
		$lotTodStr8 = $this->genLottoNumberTodCommaArr($lotN8);
		$lotTodStr9 = $this->genLottoNumberTodCommaArr($lotN9);

		$strNumberTod = $lotTodStr0 . ',' . $lotTodStr1 . ',' . $lotTodStr2 . ',' . $lotTodStr3 . ',' . $lotTodStr4 . ',' . $lotTodStr5 . ',' . $lotTodStr6 . ',' . $lotTodStr7 . ',' . $lotTodStr8 . ',' . $lotTodStr9;
		$sumAmountAll = "IFNULL(SUM(tb_lotto_number_dtl.amount),0)";
		// $sqlSumReceivedAll = "IFNULL(SUM(tb_lotto_number_dtl.received),0)";
		$sqlSumWinnerAmountAll = "SUM(IF(tb_lotto_number_dtl.winner_flg = 1,tb_lotto_number_dtl.winner_amount,0))";
		$sqlSumCommWinnerAll = "SUM(IF(tb_lotto_number_dtl.winner_flg = 1,tb_lotto_number_dtl.comm,0))";
		$sqlSumCommAll = "SUM(tb_lotto_number_dtl.comm)";
		$resLottoDtl = LottoNumberDetail::select(DB::raw("SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received"))
			->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
			->whereRaw("(tb_lotto_reward_type.reward_name = '3tong'
                    or tb_lotto_reward_type.reward_name = '3tod' 
                    or tb_lotto_reward_type.reward_name = '2up'
                    or tb_lotto_reward_type.reward_name = 'runup')")
			->where('tb_lotto_number_dtl.lotto_type', $lottoType)
			->where('tb_lotto_number_dtl.lotto_date', $resLott->lotto_date)
			->where('tb_lotto_number_dtl.user_id', $userId)
			->where('tb_lotto_number_dtl.flag', '1');


		$sqlLottoUp = $resLottoDtl->toSql();

		$sqlSumReceivedAllUp = empty($resLottoDtl->first()->received) ? 0 : $resLottoDtl->first()->received;

		$resLottoDtl2 = LottoNumberDetail::select(DB::raw("SUM(IFNULL(tb_lotto_number_dtl.received,0)) as received"))
			->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
			->whereRaw("(tb_lotto_reward_type.reward_name = '3down'
     or tb_lotto_reward_type.reward_name = '2down'
    or tb_lotto_reward_type.reward_name = 'rundown')")
			->where('tb_lotto_number_dtl.lotto_type', $lottoType)
			->where('tb_lotto_number_dtl.lotto_date', $resLott->lotto_date)
			->where('tb_lotto_number_dtl.user_id', $userId)
			->where('tb_lotto_number_dtl.flag', '1');




		$sqlSumReceivedAllDown = $resLottoDtl2->first()->received;

		/**==================== Start lotto_summary ================================= */

		if ($lottoCategory == 'up') {
			$resSummaryNumberdetail = LottoNumberDetail::select(DB::raw("
            $sumAmountAll as amount,
            $sqlSumCommAll as comm,
            $sqlSumReceivedAllUp as received,
            $sqlSumReceivedAllUp + ($sqlSumCommAll) as summary,
            $sqlSumWinnerAmountAll as winner_amount,
            $sqlSumReceivedAllUp+$sqlSumWinnerAmountAll as profit_lose,
            (($sqlSumReceivedAllUp+$sqlSumWinnerAmountAll)/$sqlSumReceivedAllUp)*100 as persen_profit_lose,
            $sqlSumCommWinnerAll as comm_winner,
            $sqlSumCommAll-$sqlSumCommWinnerAll as comm_winner_profile_lose,
            (($sqlSumCommAll-$sqlSumCommWinnerAll)/$sqlSumCommAll)*100 as comm_winner_persent_profile_lose,
            $sqlSumWinnerAmountAll+$sqlSumCommWinnerAll as summary_winner_amount,
            $sqlSumReceivedAllUp-($sqlSumWinnerAmountAll+$sqlSumCommWinnerAll) as summary_profit_lose,
            ($sqlSumReceivedAllUp-($sqlSumWinnerAmountAll+$sqlSumCommWinnerAll)/$sqlSumReceivedAllUp)*100 as summary_persen_profit_lose,
            SUM(IF(tb_lotto_reward_type.reward_name = '3tong',tb_lotto_number_dtl.comm,0)) comm_3tong,
            SUM(IF(tb_lotto_reward_type.reward_name = '3tod',tb_lotto_number_dtl.comm,0)) comm_3tod,
            SUM(IF(tb_lotto_reward_type.reward_name = '2up',tb_lotto_number_dtl.comm,0)) comm_2up,
            SUM(IF(tb_lotto_reward_type.reward_name = 'runup',tb_lotto_number_dtl.comm,0)) comm_runup,
            SUM(IF(tb_lotto_reward_type.reward_name = '3tong',tb_lotto_number_dtl.received,0)) received_3tong,
            SUM(IF(tb_lotto_reward_type.reward_name = '3tod',tb_lotto_number_dtl.received,0)) received_3tod,
            SUM(IF(tb_lotto_reward_type.reward_name = '2up',tb_lotto_number_dtl.received,0)) received_2up,
            SUM(IF(tb_lotto_reward_type.reward_name = 'runup',tb_lotto_number_dtl.received,0)) received_runup,
            SUM(IF(tb_lotto_reward_type.reward_name = '3tong',tb_lotto_number_dtl.received+tb_lotto_number_dtl.comm,0)) summary_3tong,
            SUM(IF(tb_lotto_reward_type.reward_name = '3tod',tb_lotto_number_dtl.received+tb_lotto_number_dtl.comm,0)) summary_3tod,
            SUM(IF(tb_lotto_reward_type.reward_name = '2up',tb_lotto_number_dtl.received+tb_lotto_number_dtl.comm,0)) summary_2up,
            SUM(IF(tb_lotto_reward_type.reward_name = 'runup',tb_lotto_number_dtl.received+tb_lotto_number_dtl.comm,0)) summary_runup
            "));
		} else {
			$resSummaryNumberdetail = LottoNumberDetail::select(DB::raw("
            $sumAmountAll as amount,
            $sqlSumCommAll as comm,
            $sqlSumReceivedAllDown as received,
            ($sqlSumReceivedAllDown+$sqlSumCommAll) as summary,
            $sqlSumWinnerAmountAll as winner_amount,
            ($sumAmountAll-$sqlSumCommAll)-$sqlSumWinnerAmountAll as profit_lose,
            (($sumAmountAll-$sqlSumCommAll)-$sqlSumWinnerAmountAll)/$sumAmountAll as persen_profit_lose,
            SUM(IF(tb_lotto_reward_type.reward_name = '3down',tb_lotto_number_dtl.comm,0)) comm_3down,
            SUM(IF(tb_lotto_reward_type.reward_name = '2down',tb_lotto_number_dtl.comm,0)) comm_2down,
            SUM(IF(tb_lotto_reward_type.reward_name = 'rundown',tb_lotto_number_dtl.comm,0)) comm_rundown,
            SUM(IF(tb_lotto_reward_type.reward_name = '3down',tb_lotto_number_dtl.received,0)) received_3down,
            SUM(IF(tb_lotto_reward_type.reward_name = '2down',tb_lotto_number_dtl.received,0)) received_2down,
            SUM(IF(tb_lotto_reward_type.reward_name = 'rundown',tb_lotto_number_dtl.received,0)) received_rundown,
            SUM(IF(tb_lotto_reward_type.reward_name = '3down',tb_lotto_number_dtl.received+tb_lotto_number_dtl.comm,0)) summary_3down,
            SUM(IF(tb_lotto_reward_type.reward_name = '2down',tb_lotto_number_dtl.received+tb_lotto_number_dtl.comm,0)) summary_2down,
            SUM(IF(tb_lotto_reward_type.reward_name = 'rundown',tb_lotto_number_dtl.received+tb_lotto_number_dtl.comm,0)) summary_rundown
            "));
		}

		$resSummaryNumberdetail = $resSummaryNumberdetail->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
			// ->join('tb_lotto_number_dtl', function ($join) use($userId) {
			//     $join->on('tb_lotto_number_data.id', '=', 'tb_lotto_number_dtl.data_id')
			//          ->where('tb_lotto_number_dtl.user_id',$userId);
			// })
			->where('tb_lotto_number_dtl.lotto_type', $lottoType)
			->where('tb_lotto_number_dtl.lotto_date', $resLott->lotto_date)
			->where('tb_lotto_number_dtl.flag', '1')
			->where('tb_lotto_number_dtl.user_id', $userId)
			->first();
		$response['lotto_summary'] = $resSummaryNumberdetail;
		/**==================== End lotto_summary ================================= */

		/**==================== Start lotto_list ================================= */
		$summary = $resSummaryNumberdetail->summary;
		$summary3Tong = $resSummaryNumberdetail->summary_3tong;
		$summary3Tod = $resSummaryNumberdetail->summary_3tod;
		$summary2Up = $resSummaryNumberdetail->summary_2up;
		$summaryRunUp = $resSummaryNumberdetail->summary_runup;
		$summary3Down = $resSummaryNumberdetail->summary_3down;
		$summary2Down = $resSummaryNumberdetail->summary_2down;
		$summaryRunDown = $resSummaryNumberdetail->summary_rundown;
		foreach ($lottoNumberArr as $key => $value) {
			if ($lottoCategory == 'up') {

				$sumWinnerAmount3Tong = "(SELECT 
                IFNULL(SUM((t1.received+t1.comm)*t1.reward),0) 
                FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = '3tong'
                AND t1.numbers = '$value'
                AND t1.user_id = '$userId'
                )";

				$strTod = $this->genLottoNumberTodCommaArr($value);

				$sumWinnerAmount3Tod = "(SELECT 
                IFNULL(SUM((t1.received+t1.comm)*t1.reward),0) 
                FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = '3tod'
                AND t1.numbers IN ($strTod)
                AND t1.user_id = '$userId'
                )";

				$sumWinnerAmount2Up = "(SELECT 
                IFNULL(SUM((t1.received+t1.comm)*t1.reward),0) 
                FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = '2up'
                AND t1.numbers = '$lottoNumber'
                AND t1.user_id = '$userId'
                )";

				$sumWinnerAmountRunUp = "(SELECT 
                IFNULL(SUM((t1.received+t1.comm)*t1.reward),0) 
                FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = 'runup'
                AND t1.numbers = '$lottoNumber[1]'
                AND t1.user_id = '$userId'
                )";

				$response['lotto_list'][] = LottoNumberDetail::select(DB::raw("
                ('$value') as lotto_3number,
                ('$lottoNumber') as lotto_2number,
                $sumWinnerAmount3Tong as amount_3tong,
                $summary3Tong-$sumWinnerAmount3Tong as profit_lose_3tong,
                $sumWinnerAmount3Tod as amount_3tod,
                $summary3Tod-$sumWinnerAmount3Tod as profit_lose_3tod,
                $sumWinnerAmount2Up as amount_2up,
                $summary2Up-$sumWinnerAmount2Up as profit_lose_2up,
                $sumWinnerAmountRunUp as amount_runup,
                $summaryRunUp-$sumWinnerAmountRunUp as profit_lose_runup,
                ($sumWinnerAmount3Tong+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp) as winner_all,
                $summary-($sumWinnerAmount3Tong+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp) as profit_lose,
                IFNULL((($summary-($sumWinnerAmount3Tong+$sumWinnerAmount3Tod+$sumWinnerAmount2Up+$sumWinnerAmountRunUp))/$summary)*100,0) as persen_profit_lose
                "))
					->where('flag', '1')
					->where('tb_lotto_number_dtl.user_id', $userId)
					->join('tb_lotto_reward_type', 'tb_lotto_number_dtl.lotto_reward_type', '=', 'tb_lotto_reward_type.id')
					->first();
			} else {

				$sumWinnerAmount2Down = "(SELECT 
                IFNULL(SUM((t1.received+t1.comm)*t1.reward),0) 
                FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = '2down'
                AND t1.numbers = '$lottoNumber'
                AND t1.user_id = '$userId'
                )";

				$sumWinnerAmountRunDown = "(SELECT 
                IFNULL(SUM((t1.received+t1.comm)*t1.reward),0) 
                FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = 'rundown'
                AND t1.numbers = '$lottoNumber[1]'
                AND t1.user_id = '$userId'
                )";

				$sumWinnerAmount3Down = "(SELECT 
                IFNULL(SUM((t1.received+t1.comm)*t1.reward),0) 
                FROM tb_lotto_number_dtl t1
                INNER JOIN tb_lotto_reward_type t2 ON t1.lotto_reward_type = t2.id
                WHERE t1.lotto_type = '$lottoType'
                AND t1.lotto_date = '$resLott->lotto_date'
                AND t2.reward_name = '3down'
                AND t1.numbers = '$value'
                AND t1.user_id = '$userId'
                )";

				$response['lotto_list'][] = LottoNumberDetail::select(DB::raw("
                ('$value') as lotto_3number,
                ('$lottoNumber') as lotto_2number,
                $sumWinnerAmount3Down as amount_3down,
                $summary3Down-$sumWinnerAmount3Down as profit_lose_3down,
                $sumWinnerAmount2Down as amount_2down,
                $summary2Down-$sumWinnerAmount2Down as profit_lose_2down,
                $sumWinnerAmountRunDown as amount_rundown,
                $summaryRunDown-$sumWinnerAmountRunDown as profit_lose_rundown,
                ($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown) as winner_all,
                $summary-($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown) as profit_lose,
                IFNULL((($summary-($sumWinnerAmount3Down+$sumWinnerAmount2Down+$sumWinnerAmountRunDown))/$summary)*100,0) as persen_profit_lose

                "))
					->where('flag', '1')
					->where('tb_lotto_number_dtl.user_id', $userId)
					->first();
			}
		}
		/**==================== End lotto_list ================================= */
		return $response;
	}
}
