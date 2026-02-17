<?php
	session_start();
	// Connect to database
	include('DBconnect.php');
	$conn = connect();

	// If session is not set, validate login and set session
	if (!isset($_SESSION['login_sID']) || !isset($_SESSION['login_sName'])){

		// Check if the form input values are passed corectly from index.php
		if (isset($_POST['sID']) && isset($_POST['sName'])) {
			// Get values from the form (user input)
			$login_sID = htmlspecialchars($_POST['sID']);
			$login_sName = htmlspecialchars($_POST['sName']);

			// Server side, check if the form fileds are empty
			if (empty($login_sID) || empty($login_sName)) {
				header('Location: index.php');
				exit();
			}
		
			// Validate loggin using database
			try {
				$sql = "SELECT * FROM Staff WHERE sID = :id AND sName = :n ";
				$query = $conn->prepare($sql);
				$query->execute(array("id" => $login_sID, "n" => $login_sName));
				$staff = $query->fetch();

				if (!$staff) {
					header('Location: index.php');
					exit();
				}
				$_SESSION['login_sID'] = $staff['sID'];
				$_SESSION['login_sName'] = $staff['sName'];
				
			} catch (PDOException $e) {
			echo "PDOException: ".$e->getMessage();
			}
		} else {
			header("Location: index.php");
			exit();
		}	
	}

	// Sesion is set, use it across all the pages
	$login_sID = $_SESSION['login_sID'];
	$login_sName = $_SESSION['login_sName'];

	// Get all the appointments information for the logged staff member
	try {
		$sql = "SELECT * FROM Appointment a JOIN Patient p WHERE a.sID = :id AND p.pID = a.pID";
		$query = $conn->prepare($sql);
		$query->execute(array("id" => $login_sID));
		$appointments = $query->fetchAll();
	} catch (PDOException $e) {
		echo "PDOException: ".$e->getMessage();
	}

	// Get all the prescriptions information for the logged staff member
	try {
		$sql = "SELECT * FROM Medication m
			JOIN Prescription p WHERE m.mID = p.mID
			AND p.sID = :sID
			ORDER BY p.pID, p.mID, p.prDate DESC";
		$query = $conn->prepare($sql);
		$query->execute(array("sID" => $login_sID));
		$prescriptions = $query->fetchAll();
	} catch (PDOException $e) {
		echo "PDOException: ".$e->getMessage();
	}




	$conn = null;
?>


<!DOCTYPE html>
<html>
	<head>
		<title>Staff - Appintments</title>
		<link rel="stylesheet" href="style.css">
		<script type="text/javascript">
			// Decide if the delete button should be triggered
			function validateDelete () {
				var checkbox_array = document.getElementsByName("selected_pres_string[]");
				var temp = false;
				for (let i=0; i<checkbox_array.length; i++){
					if (checkbox_array[i].checked) {
						temp = true;
						break;
					}
				}
				if (!temp){
					alert("Select at least one prescription.");
					return false;
				}
				return true;

			}
		</script>	
	</head>
	<body>
		<h1>COMP8870 Healthcare</h1>

		<div class="container">

			<!-- Staff ID and Name -->
			<div class="main_container" name="small_container" id="staff_info">
				<p>Doctor Information:
					Displaying data for <?php echo $login_sName . " (sID = " . $login_sID . ")" ?>
					<button class="myButton" id="exit" onclick="location.href='index.php';">Exit</button>
				</p>
			</div>

			<!-- Appointments Section -->
			<div class="main_container" name="small_container" id="appointments_info">
				<h2>Appointments</h2>
				<table class="styled_table">
					<tr>
						<th>Date</th>
						<th>Time</th>
						<th>Patient</th>
						<th>Action</th>
					</tr>

					<?php
						foreach ($appointments as $row) : ?>
							<tr>
								<td><?php echo $row['aDate']?></td>
								<td><?php echo $row['aTime']?></td>
								<td><?php echo "".$row['pName']." (pID ".$row['pID'].""?>)</td>
								<td>
									<!-- Pass info (input hidden) to move.php file -->
									<form action="move.php" method="POST">
										<input type="hidden" name="appointment_date" value="<?php echo $row['aDate']?>">
										<input type="hidden" name="appointment_time" value="<?php echo $row['aTime']?>">
										<input type="hidden" name="patient_id" value="<?php echo $row['pID']?>">
										
										<button type="submit" class="myButton">Move</button>
									</form>	
								</td>
							</tr>
						
					<?php endforeach; ?>
				</table>
			</div>

			<!-- Prescriptions Section -->
			<div class="main_container" name="small_container" id="prescriptions_info">
				<h2>Prescriptions</h2>
				<form action="delete.php" method="POST">
					<table class="styled_table">
						<tr>
							<th>Patient</th>
							<th>mID</th>
							<th>Date</th>
							<th>Name</th>
							<th>Dosage</th>
							<th>Price</th>
							<th><button type="submit" class="myButton" onclick="return validateDelete()">Delete</button></th>
						</tr>
						<?php foreach ($prescriptions as $row) : ?>
							<tr>
								<td><?php echo $row['pID'] ?></td>
								<td><?php echo $row['mID'] ?></td>
								<td><?php echo $row['prDate'] ?></td>
								<td><?php echo $row['mName'] ?></td>
								<td><?php echo $row['mDosage'] ?></td>
								<td><?php echo $row['prPrice'] ?></td>
								<td><input type="checkbox" name="selected_pres_string[]" value="<?php echo implode(" | ", array($row['pID'], $row['mID'], $row['prDate']));?>">
								</td>

								<!-- !!! Don't forget that you'll need logged_sID as well for the next page-->		
							</tr>
						<?php endforeach; ?>
					</table>
				</form>
			</div>	
		</div>	
	</body>
</html>