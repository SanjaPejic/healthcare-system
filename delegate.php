<?php
	session_start();
	require_once 'DBconnect.php';

	// Check if the staff member is logged in, and redirect to index.php if they're not
	if (!isset($_SESSION['login_sID']) || !isset($_SESSION['login_sName'])) {
		header("Location: index.php");
		exit();
	}

	// Ensure all required data is received
	if (!isset($_POST['appointment_date']) || !isset($_POST['appointment_time']) || !isset($_POST['patient_id']) || !isset($_POST['selected_staff'])) {
	     header("Location: index.php");
	     exit();
	}

	// Recieve forwarded variables from move.php file
	$appointment_date = $_POST['appointment_date'];
	$appointment_time = $_POST['appointment_time'];
	$patient_id = $_POST['patient_id'];
	$selected_staff = $_POST['selected_staff'];
	$login_sID = $_SESSION['login_sID'];

	// Update the Appointment table (in the database), assigning the appointment to the new (selected) staff
	$conn = connect();
	try {
		$sql = "UPDATE Appointment SET sID = :sNew
			WHERE aDate = :d
			AND aTime = :t
			AND pID = :p
			AND sID = :sOld";
		$query = $conn->prepare($sql);
		$query->execute(array("sNew" => $selected_staff, "d" => $appointment_date, "t" => $appointment_time, "p" => $patient_id, "sOld" => $login_sID));

		$conn = null;
	} catch (PDOException $e) {
		echo "PDOException: ".$e->getMessage();
	}

	header("Location: staff.php");
	exit();
?>