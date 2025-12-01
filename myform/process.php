<?php

$id = $_POST["id"] ?? '';
$name = $_POST["name"] ?? '';
$email = $_POST["email"] ?? '';
$password = $_POST["password"] ?? '';

$error='';

if (empty($id)) {
    $error = "ID is required.";
} elseif (!preg_match('/^\d+$/',$id)) {
    $error = "ID must contain only number";
}

if (empty($name)) {
    $error = "Name is required.";
} elseif (!preg_match('/^[a-zA-Z\s]+$/',$name)) {
    $error = "Name contain only number and spaces.";
}

if (empty($email)) {
    $error = "Email is required.";
} elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format.";
}

if (empty($password)) {
    $error = "Password is required.";
} elseif (strlen($password) < 8) {
    $error = "Password must be at least 8 characters long.";
}

// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // your MySQL password
$dbname = "myData";
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Collect and sanitize form data
$id = mysqli_real_escape_string($conn, $_POST['id']);
$user = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$pass = mysqli_real_escape_string($conn, $_POST['password']);

// Insert data into table
$sql = "INSERT INTO user (id, name, email, password) VALUES ('$id','$user', '$email', '$pass')";
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
