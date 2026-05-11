<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'elogbook_magang');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHAR', 'utf8mb4');

function getDB() : PDO 
{
	static $pdo = null;

	if ($pdo === null) {
		$data = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHAR;
		$opt = [
			PDO::ATTR_ERRMODE 				=> PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE 	=> PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES 		=> false,
		];

		try {
			$pdo = new PDO($data, DB_USER, DB_PASS, $opt);
		} catch (PDOException $e) {
			http_response_code(500);
			die(json_encode([
				'error' 	=> 'Koneksi database gagal!',
				'message' 	=> $e->getMessage()
			]));
		}
	}
	return $pdo;
}