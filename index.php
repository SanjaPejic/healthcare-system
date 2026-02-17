<?php
    // Clear login session and reload the page to ensure the user (staff) is logged out before showing the login form
    // Use stored session values to prefill the staff login form after logout
    $staffID="";
    $staffName="";
    session_start();
    if (isset($_SESSION['login_sID'])) {
        $_SESSION['TEMP_sID']=$_SESSION['login_sID']; 
        $_SESSION['TEMP_sName']=$_SESSION['login_sName'];
        unset($_SESSION['login_sID']);
        unset($_SESSION['login_sName']);
        header("Location: index.php");
        exit();
    }

    // Prefill form with the previous session's sID and sName
    if(isset($_SESSION['TEMP_sID']) && isset($_SESSION['TEMP_sName'])){
        $staffID=$_SESSION['TEMP_sID'];
        $staffName=$_SESSION['TEMP_sName'];
    }
?>

<!DOCTYPE html>
    <head>
        <title>COMP8870 Healthcare</title>
        <link rel="stylesheet" href="style.css">
        <script type="text/javascript">

            function showLogin(role) {
                document.getElementById('patientLogin').style.display = (role == 'patient') ? 'block' : 'none';
                document.getElementById('staffLogin').style.display = (role == 'staff') ? 'block' : 'none';
            }

            function validatePatient() {
                var pID = document.getElementById('pID').value;
                var pNHS = document.getElementById('pNHS').value;
                if (pID == "" && pNHS == "") {
                    document.getElementById('pError').innerText = "Patient ID or NHS Number is required.";
                    return false;
                }
                return true;
            }

            function validateStaff() {
                var sName = document.getElementById('sName').value;
                var sID = document.getElementById('sID').value;
                if (sName == "" || sID == "") {
                    document.getElementById('sError').innerText = "Both Name and ID are required.";
                    return false;
                }
                return true;
            }
        </script>

    </head>
    <body>
        <h1>COMP8870 Healthcare</h1>
        <div class="main_container">
            <p>Please log in using the appropriate method below.</p>

            <!-- Toggle Buttons -->
            <button type="button" class="myButton" onclick="showLogin('patient')">User Login</button>
            <button type="button" class="myButton" onclick="showLogin('staff')">Staff Login</button>

            <!-- Patient Login Form -->
            <div id="patientLogin" class="login_form">
                <h2>User Login</h2>
                <form id="patientForm" action="patient.php" method="POST">
                    <label for="pID">Patient ID:</label>
                    <input type="number" min="0" class="inputBox" id="pID" name="pID" placeholder="Enter Patient ID">
                    <br>

                    <label for="pNHS">NHS Number:</label>
                    <input type="number" min="0" class="inputBox" id=pNHS name="pNHS" placeholder="Enter NHS Number">
                    <br>
                    <p class="error" id="pError"></p>

                    <input type="submit" class="myButton" name="formButton" value="Enter" onclick="return validatePatient()">
                    
                </form>
            </div>
            
            <!-- Staff Login Form -->
            <div id="staffLogin" class="login_form">
                <h2>Staff Login</h2>
                <form id="staffForm" action="staff.php" method="POST">
                    <label for="sName">Staff Name:</label>
                    <?php
                    echo '<input type="text" class="inputBox" id="sName" name="sName" placeholder="Enter Staff Name" value="'.$staffName.'">'
                    ?>
                    <br>

                    <label for="sID">Staff ID:</label>
                    <?php
                    echo '<input type="number" min="0" class="inputBox" id="sID" name="sID" placeholder="Enter Staff ID" value="'.$staffID.'">'
                    ?>
                    <br>
                    <p class="error" id="sError"></p>

                    <input type="submit" class="myButton" name="formButton" value="Enter" onclick="return validateStaff()">
                    
                </form>
            </div>
        </div>
    </body>
</html>