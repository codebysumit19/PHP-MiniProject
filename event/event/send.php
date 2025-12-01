<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: ../login.php');
  exit;
}



// Database connection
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
$name = mysqli_real_escape_string($conn, $_POST['name']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$date = mysqli_real_escape_string($conn, $_POST['date']);
$stime = mysqli_real_escape_string($conn, $_POST['stime']);
$etime = mysqli_real_escape_string($conn, $_POST['etime']);
$type = mysqli_real_escape_string($conn, $_POST['type']);
$happend = mysqli_real_escape_string($conn, $_POST['happend']);


// Insert data into table
$sql = "INSERT INTO events (name, address, date, stime, etime, type, happend) VALUES ('$name', '$address', '$date', '$stime', '$etime', '$type', '$happend')";
if ($conn->query($sql) === TRUE) {
    //echo "New record created successfully";
    header("Location: ../submit.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
