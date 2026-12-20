<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_login_agency extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('mg_password');
	}

	// Same checks as Model_login: accepts md5 and password_hash() values, upgrades md5 on login.
	public function login ($data, $table) {
		$plain = (string) $data['age_password'];
		$name  = (string) $data['age_username'];
		if ($plain === '' || $name === '') {
			return array();
		}

		$this->db->select('*');
		$this->db->from($table);
		$this->db->where('age_username', $name);
		$rows = $this->db->get()->result_array();

		$matches = array();
		foreach ($rows as $row) {
			$stored = isset($row['age_password']) ? $row['age_password'] : '';
			if ( ! mg_password_verify($plain, $stored)) {
				continue;
			}
			if (mg_password_is_legacy($stored) && $this->column_length($table, 'age_password') >= 60) {
				$this->db->where('age_username', $name);
				$this->db->where('age_password', $stored);
				$this->db->update($table, array('age_password' => mg_password_hash($plain)));
			}
			$matches[] = $row;
		}
		return $matches;
	}

	private function column_length ($table, $column) {
		foreach ($this->db->field_data($table) as $field) {
			if ($field->name === $column) {
				return (int) $field->max_length;
			}
		}
		return 0;
	}

}

/* End of file model_login_agency.php */
/* Location: ./application/models/model_login_agency.php */
