<?php
   	define('DB_SERVER', 'localhost');
   	define('DB_USERNAME', 'root');
   	define('DB_PASSWORD', '');
   	define('DB_DATABASE', 'studentportal');
	$dsn = "mysql:host=". DB_SERVER .";dname=". DB_USERNAME ."";
	try {
		$db = new PDO($dsn,DB_USERNAME);
	}catch(PDOException $e) {
		$error = $e -> getMessage();
	}
?>