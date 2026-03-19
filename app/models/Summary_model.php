<?php
class Summary_model extends CI_Model
{
	public $table;
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function getwhereall($key, $var)
	{
		$this->db->select('*');
		$this->db->where($key, $var);
		$query = $this->db->get('tb_role_user');
		return $query->row();
	}

	public function getusers($var)
	{
		$this->db->select('*');
		$this->db->where('id', $var);
		$query = $this->db->get('tb_users');
		return $query->row();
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
