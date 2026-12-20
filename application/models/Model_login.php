<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_login extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('mg_password');
	}

	public function login_base ($data, $table) {
		return $this->find_and_verify($table, 'bas_name', $data['bas_name'], 'bas_pass', $data['bas_pass']);
	}

	public function login ($data, $table) {
		return $this->find_and_verify($table, 'acc_username', $data['acc_username'], 'acc_password', $data['acc_password'], TRUE);
	}

	public function login_merchant ($data, $table) {
		return $this->find_and_verify($table, 'username', $data['acc_username'], 'password', $data['acc_password']);
	}

	public function login_normal ($data, $table) {
		return $this->find_and_verify($table, 'acc_username', $data['acc_username'], 'acc_password', $data['acc_password']);
	}

	public function login_user ($data, $table) {
		return $this->find_and_verify($table, 'usr_username', $data['usr_username'], 'usr_password', $data['usr_password']);
	}

	public function login_user_by_email ($data, $table) {
		return $this->find_and_verify($table, 'usr_email', $data['usr_email'], 'usr_password', $data['usr_password']);
	}

	/*
	 * Finds the rows for this login name and keeps only those whose stored password matches.
	 * Returns the same result_array() shape the old queries returned. Old md5 hashes that match
	 * are upgraded to password_hash() when the column can hold one.
	 */
	private function find_and_verify ($table, $user_col, $user_val, $pass_col, $plain, $join_branches = FALSE) {
		$plain = (string) $plain;
		if ($plain === '' || (string) $user_val === '') {
			return array();
		}

		$this->db->select('*');
		$this->db->from($table);
		if ($join_branches) {
			$this->db->join('branches', "branches.bra_id = $table.bra_id");
		}
		$this->db->where("$table.$user_col", $user_val);
		$rows = $this->db->get()->result_array();

		$matches = array();
		foreach ($rows as $row) {
			$stored = isset($row[$pass_col]) ? $row[$pass_col] : '';
			if ( ! mg_password_verify($plain, $stored)) {
				continue;
			}
			if (mg_password_is_legacy($stored)) {
				$this->upgrade_legacy_hash($table, $user_col, $user_val, $pass_col, $stored, $plain);
			}
			$matches[] = $row;
		}
		return $matches;
	}

	// Replaces a matching md5 hash with password_hash(). Skipped if the column is too short.
	private function upgrade_legacy_hash ($table, $user_col, $user_val, $pass_col, $old_hash, $plain) {
		if ($this->column_length($table, $pass_col) < 60) {
			return;
		}
		$this->db->where($user_col, $user_val);
		$this->db->where($pass_col, $old_hash);
		$this->db->update($table, array($pass_col => mg_password_hash($plain)));
	}

	private function column_length ($table, $column) {
		static $cache = array();
		$key = $table.'.'.$column;
		if ( ! array_key_exists($key, $cache)) {
			$cache[$key] = 0;
			foreach ($this->db->field_data($table) as $field) {
				if ($field->name === $column) {
					$cache[$key] = (int) $field->max_length;
				}
			}
		}
		return $cache[$key];
	}

}

/* End of file model_login.php */
/* Location: ./application/models/model_login.php */
