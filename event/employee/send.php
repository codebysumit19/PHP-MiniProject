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
$ename = mysqli_real_escape_string($conn, $_POST['ename']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$gender = mysqli_real_escape_string($conn, $_POST['gender']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$pnumber = mysqli_real_escape_string($conn, $_POST['pnumber']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$designation = mysqli_real_escape_string($conn, $_POST['designation']);
$salary = mysqli_real_escape_string($conn, $_POST['salary']);
$joining_date = mysqli_real_escape_string($conn, $_POST['joining_date']);
$aadhar = mysqli_real_escape_string($conn, $_POST['aadhar']);

// Insert data into table
$sql = "INSERT INTO employees (ename, dob, gender, email, pnumber, address, 
                              designation, salary, joining_date, aadhar)
                    VALUES ('$ename', '$dob', '$gender', '$email', '$pnumber', '$address', 
                            '$designation', '$salary', '$joining_date', '$aadhar')";


if ($conn->query($sql) === TRUE) {
    //echo "New record created successfully";
    header("Location: ../submit.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
