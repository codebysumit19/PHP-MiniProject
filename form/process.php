<?php
 
$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
 
if ($id === '') {
    $errors[] = 'Id is required.';
} elseif (!preg_match('/^\d+$/',$id)) {
    $errors[] = 'Id may contain only number.';
}

if ($name === '') {
    $errors[] = 'Name is required.';
} elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
    $errors[] = 'Name may contain only letters and spaces.';
}
 
if ($email === '') {
    $errors[] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email must be a valid email address.';
}
 
if ($password === '') {
    $errors[] = 'Password is required.';
} elseif (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters long.';
}
 

$servername = "localhost";
$username = "root";
$password = ""; // your MySQL password
$dbname = "Users";
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$id=mysqli_real_escape_string($conn, $_POST['id']);
$user = mysqli_real_escape_string($conn, $_POST['username']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$pass = mysqli_real_escape_string($conn, $_POST['password']);
// Insert data into table
$sql = "INSERT INTO userData (userid, username, useremail, userpassword) VALUES ('$id', '$user', '$email', '$pass' )";
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
// Close connection
$conn->close();
?>

