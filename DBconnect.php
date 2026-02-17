<?php
	function connect () {
		$host = 'dragon.ukc.ac.uk';
		$dbname = 'sp990';
		$user = 'sp990';
		$pwd = 'yt#otch';
		try {
			$conn = new PDO ("mysql:host=$host;dbname=$dbname", $user, $pwd);
			$conn->setAttribute (PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			return $conn;

		} catch (PDOException $e) {
			echo "PDOException: ".$e->getMessage();
		}
	}
?>