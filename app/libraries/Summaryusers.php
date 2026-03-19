<?php defined('BASEPATH') or exit('No direct script access allowed');

class Summaryusers
{
	public $CI;
	public function __construct()
	{
		$this->CI = get_instance();
		$this->CI->load->model('summary_model');
		$this->summary_model = $this->CI->summary_model;
	}

	public function getdata($data)
	{
		$credit = $this->checkcredit($data->user_id);
		if (empty($credit)) {
			return $this->showData($data);
		}

		$ref = $this->getref($data->user_id);
		if (empty($ref)) {
			return $this->showData($data, $credit);
		}

		$win = 0;
		$lose = 0;
		$wl = 0;
		$usecredit = 0;
		foreach ($ref as $v) {
			//summerry win/lose
			if ($v->winner_flg) {
				$win += $v->winner_amount;
			} else {
				$lose += $v->amount;
			}
			$usecredit += $v->amount;
		}
		$wl = $lose - $win;

		return $this->showData($data, $usecredit, $credit - $usecredit, $wl);
	}

	private function checkcredit($user_id = null)
	{
		if (empty($user_id)) {
			return null;
		}
		$row = $this->summary_model->getusers($user_id);
		if($row){
			return $row->credit;
		}else{
			return 0;
		}
		
	}

	private function getref($user_id = null)
	{
		$firstday = date('Y-m-d', strtotime("this week"));
		$row = $this->summary_model->getdatawithuser($user_id, $firstday);
		return $row;
	}

	private function showData($data = null,  $remain = null, $usecredit = null, $wl = null)
	{
		return (object)[
			'users' => $data,
			'remain' => (empty($remain)) ? "ไม่มีข้อมูล" : $this->paseNumber($remain),
			'used' => (empty($usecredit)) ? "ไม่มีข้อมูล" : $this->paseNumber($usecredit),
			'wl' => (empty($wl)) ? "ไม่มีข้อมูล" : $this->paseNumber($wl),
		];
	}

	function paseNumber($val)
	{
		return number_format($val, 2);
	}
}