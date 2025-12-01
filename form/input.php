<?php
echo "Registration Successful";

echo  '<br>';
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