<?php
	session_start();
	require_once 'DBconnect.php';

	// Check if the staff member is logged in, and redirect to index.php if they're not
	if (!isset($_SESSION['login_sID']) || !isset($_SESSION['login_sName'])) {
		header("Location: index.php");
		exit();
	}

	// Check if staff.php succsesfully forwarded all the needed data
	if (!isset($_POST['appointment_date']) || !isset($_POST['appointment_time']) || !isset($_POST['patient_id'])) {
		header("Location: staff.php");
		exit();
	}

	// Recieve forwarded variables from staff.php file
	$appointment_date = $_POST['appointment_date'];
	$appointment_time = $_POST['appointment_time'];
	$patient_id = $_POST['patient_id'];
	$login_sID = $_SESSION['login_sID'];

	// Fetch available substitues (staff)
	$conn = connect();
	try {
		$sql = "SELECT * FROM Staff WHERE sID != :id AND sID NOT IN (SELECT sID FROM Appointment WHERE aDate = :d AND aTime = :t)";
		$query = $conn->prepare($sql);
		$query->execute(array("id" => $login_sID, "d" => $appointment_date, "t" => $appointment_time));
		$available_staff = $query->fetchAll();
	} catch (PDOException $e) {
		echo "PDOException: ".$e->getMessage();
	}
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Move Appointment</title>
		<link rel="stylesheet" href="style.css">
		<script type="text/javascript">

			// Decide if the delegate button should be triggered
			function delegate () {
				var radio_array = document.getElementsByName("selected_staff");
				var temp = false;
				for (let i=0; i<radio_array.length; i++){
					if (radio_array[i].checked) {
						temp = true;
						break;
					}
				}
				if (!temp){
					alert("Select one substitute staff member.");
					return false;
				}
				return true;

			}
		</script>	
	</head>
	<body>
		<h1>COMP8870 Healthcare</h1>

		<div class="container">

		<div class="main_container" name="small_container">
			<p>Alternatives for appointment on <?php echo $appointment_date ?> at <?php echo $appointment_time ?> by sID = <?php echo $login_sID ?>
			<button class="myButton" id="exit" onclick="location.href='index.php';">Exit</button>
			</p>
		</div>
		
		<div class="main_container" name="small_container" id="alternative_staff">
			<h2>Alternative staff:</h2>
			<form action="delegate.php" method="POST">
				<!-- Pass info (input hidden) to delegate.php file -->
				<input type="hidden" name="appointment_date" value="<?php echo $appointment_date?>">
				<input type="hidden" name="appointment_time" value="<?php echo $appointment_time?>">
				<input type="hidden" name="patient_id" value="<?php echo $patient_id?>">

				<table class="styled_table">
					<tr>
						<th>Name</th>
						<th>Type</th>
						<th>sID</th>
						<th><button type="submit" class="myButton" onclick="return delegate()">Delegate</button></th>
					</tr>
					<?php foreach ($available_staff as $row) : ?>
						<tr>
							<td><?php echo $row['sName'] ?></td>
							<td><?php echo $row['sType'] ?></td>
							<td><?php echo $row['sID'] ?></td>
							<td><input type="radio" name="selected_staff" value="<?php echo $row['sID'];?>"></td>
						</tr>
					<?php endforeach; ?>
				</table>
				<br>
			</form>
		</div>
		</div>	
	</body>
	</head>
</html>