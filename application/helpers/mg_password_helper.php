<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Password helpers.
 *
 * Old accounts store unsalted md5() hashes (32 hex characters). New hashes use password_hash()
 * (bcrypt, 60 characters). Logins accept both, and an md5 hash is replaced with a bcrypt hash the
 * next time its owner logs in successfully, as long as the column is wide enough (see
 * db/widen_password_columns.sql).
 */

if ( ! function_exists('mg_password_is_legacy'))
{
	// True when the stored value is an old md5 hash.
	function mg_password_is_legacy($stored)
	{
		$stored = (string) $stored;
		return strlen($stored) === 32 && ctype_xdigit($stored);
	}
}

if ( ! function_exists('mg_password_verify'))
{
	// Checks a typed password against a stored md5 or password_hash() value.
	function mg_password_verify($plain, $stored)
	{
		$plain  = (string) $plain;
		$stored = (string) $stored;
		if ($stored === '') {
			return FALSE;
		}
		if (mg_password_is_legacy($stored)) {
			return hash_equals(strtolower($stored), md5($plain));
		}
		return password_verify($plain, $stored);
	}
}

if ( ! function_exists('mg_password_hash'))
{
	function mg_password_hash($plain)
	{
		return password_hash((string) $plain, PASSWORD_DEFAULT);
	}
}

if ( ! function_exists('mg_password_hash_for'))
{
	/*
	 * Hash for saving into $table.$column. Uses password_hash() when the column can hold 60+
	 * characters, and falls back to md5 while the column is still the old 32-character size, so
	 * saving never cuts a hash short. Run db/widen_password_columns.sql to switch to the strong hash.
	 */
	function mg_password_hash_for($table, $column, $plain)
	{
		static $lengths = array();
		$key = $table.'.'.$column;
		if ( ! array_key_exists($key, $lengths)) {
			$lengths[$key] = 0;
			$CI =& get_instance();
			foreach ($CI->db->field_data($table) as $field) {
				if ($field->name === $column) {
					$lengths[$key] = (int) $field->max_length;
				}
			}
		}
		return $lengths[$key] >= 60 ? mg_password_hash($plain) : md5((string) $plain);
	}
}
