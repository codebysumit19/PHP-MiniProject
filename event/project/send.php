<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: ../login.php');
  exit;
}



$servername = "localhost";
$username = "root";
$password = ""; // your MySQL password
$dbname = "alldata";
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect and sanitize form data
$pname = mysqli_real_escape_string($conn, $_POST['pname']);
$cname = mysqli_real_escape_string($conn, $_POST['cname']);
$pmanager = mysqli_real_escape_string($conn, $_POST['pmanager']);
$sdate = mysqli_real_escape_string($conn, $_POST['sdate']);
$edate = mysqli_real_escape_string($conn, $_POST['edate']);
$status = mysqli_real_escape_string($conn, $_POST['status']);
$pdescription = mysqli_real_escape_string($conn, $_POST['pdescription']);

// Insert data into table
$sql = "INSERT INTO projects (pname, cname, pmanager, sdate, edate, status, pdescription) VALUES ('$pname', '$cname', '$pmanager', '$sdate', '$edate', '$status', '$pdescription')";
if ($conn->query($sql) === TRUE) {
    //echo "New record created successfully";
    header("Location: ../submit.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>