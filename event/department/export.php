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
$sql = "SELECT * FROM departments";
$result = $conn->query($sql);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="events.csv"');

$output = fopen('php://output', 'w');
// Header row
fputcsv($output, ['Department ID', 'Department Name', 'Email', 'Contact Number', 'Number of Employees', 'Department Responsibilities', 'Annual Budget', 'Department Status', 'Description']);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['dname'],
            $row['email'],
            $row['number'],
            $row['nemployees'],
            $row['resp'],
            $row['budget'],
            $row['status'],
            $row["description"]
        ]);
    }
}

fclose($output);
$conn->close();
?>
