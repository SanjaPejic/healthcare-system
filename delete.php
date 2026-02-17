<?php
	session_start();
	require_once 'DBconnect.php';
	$conn = connect();

	// Check if the staff member is logged in, and redirect to index.php if they're not
	if (!isset($_SESSION['login_sID']) || !isset($_SESSION['login_sName'])) {
		header("Location: index.php");
		exit();
	}

	// Ensure all required data is received
	if (!isset($_POST['selected_pres_string'])) {
	     header("Location: index.php");
	     exit();
	}

	// Recieve forwarded variables from staff.php file
	$selected_pres_string = $_POST['selected_pres_string'];
	$login_sID = $_SESSION['login_sID'];

	// Get all variables from the array of all selected strings
	foreach ($selected_pres_string as $rowString) {
		
		$selected_pres = explode("|", $rowString);

		$patient_id = $selected_pres[0];
		$medication_id = $selected_pres[1];
		$prescription_date = $selected_pres[2];
		
		// Update the Prescription tabel (in the database), deleting rows with selected prescriptions
		try {
			$sql = "DELETE FROM Prescription
				WHERE pID = :pID
				AND mID = :mID
				AND sID = :sID
				AND prDate = :prD";
			$query = $conn->prepare($sql);
			$query->execute(array("pID" => $patient_id, "mID" => $medication_id, "sID" => $login_sID, "prD" => $prescription_date));

		} catch (PDOException $e) {
			echo "PDOException: ".$e->getMessage();
		}
	}
	$conn = null;

	header("Location: staff.php");
	exit();
?>