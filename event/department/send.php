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
$dname = mysqli_real_escape_string($conn, $_POST['dname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$number = mysqli_real_escape_string($conn, $_POST['number']);
$nemployees = mysqli_real_escape_string($conn, $_POST['nemployees']);
$resp = mysqli_real_escape_string($conn, $_POST['resp']);
$budget = mysqli_real_escape_string($conn, $_POST['budget']);
$status = mysqli_real_escape_string($conn, $_POST['status']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

// Insert data into table
$sql = "INSERT INTO departments (dname, email, number, nemployees, resp, budget, status, description) VALUES ('$dname', '$email', '$number', '$nemployees', '$resp', '$budget', '$status', '$description')";
if ($conn->query($sql) === TRUE) {
    //echo "New record created successfully";
    header("Location: ../submit.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>