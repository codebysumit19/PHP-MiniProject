<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: ../login.php');
  exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "alldata";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch data
$sql = "SELECT * FROM employees";
$result = $conn->query($sql);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="events.csv"');

$output = fopen('php://output', 'w');
// Header row
fputcsv($output, ['id', 'ename', 'dob', 'gender', 'email', 'pnumber', 'address', 'designation', 'salary', 'joining_date', 'aadhar']);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row["id"],
            $row["ename"],
            $row["dob"],
            $row["gender"],
            $row["email"],
            $row['pnumber'],
            $row["address"],
            $row["designation"],
            $row["salary"],
            $row["joining_date"],
            $row['aadhar']
        ]);
    }
}

fclose($output);
$conn->close();
?>
