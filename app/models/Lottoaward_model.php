<?php
class Lottoaward_model extends CI_Model
{
	public $table;
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function getwhereall($table,$key, $var)
	{
		$this->db->select('*');
		$this->db->where($key, $var);
		$query = $this->db->get($table);
		return $query->result();
	}

	public function getRowId($table, $var)
	{
		$this->db->select('*');
		$this->db->where('id', $var);
		$query = $this->db->get($table);
		return $query->row();
	}

	public function querySql($sql)
	{
		$query = $this->db->query($sql);
		return $query;
	}

	public function resLottoNumReward($key,$lotto_type,$lotto_date)
	{
		$this->db->select('*');
		$this->db->where('lotto_reward_type', $key);
		$this->db->where('lotto_type', $lotto_type);
		$this->db->where('lotto_date', $lotto_date);
		$this->db->where('flag', 1);
		$query = $this->db->get('tb_lotto_number_data');
		return $query->result();
	}

	public function getdatawithuser($var, $date = null)
	{
		$this->db->select('*');
		$this->db->where('user_id', $var);
		if(!empty($date)){
			$this->db->where('lotto_date >=', $date);
		}		
		$query = $this->db->get('tb_lotto_number_data');
		return $query->result();
	}
}
