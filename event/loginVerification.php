<?php

session_start();
if (isset($_POST['email']) && isset($_POST['password'])) {
  // Simulate successful login (replace with real authentication logic)
  $_SESSION['email'] = $_POST['email'];
  header('Location: link.php');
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

// Function to sanitize input
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Check if login form is submitted
if (isset($_POST['login'])) {
    $email = sanitize_input($_POST['email']);
    $password = sanitize_input($_POST['password']);

    // Query to find user by email
    $sql = "SELECT * FROM signup WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if ($password === $user['password']) {
            echo "Login successful" . $user['userName'];          
            header("Location: link.php");

        } else {
            echo "Incorrect password. Please try again.";
        }
    } else {
        echo "No account found with that email. Please register first.";
    }
} else {
    echo "Invalid request.";
}

// Close connection
$conn->close();
?>