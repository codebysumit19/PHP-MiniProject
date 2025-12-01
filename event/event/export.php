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
$sql = "SELECT * FROM events";
$result = $conn->query($sql);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="events.csv"');

$output = fopen('php://output', 'w');
// Header row
fputcsv($output, ['ID', 'Name', 'Address', 'Date', 'Start Time', 'End Time', 'Type', 'Happened']);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['name'],
            $row['address'],
            $row['date'],
            $row['stime'],
            $row['etime'],
            $row['type'],
            $row['happend']
        ]);
    }
}

fclose($output);
$conn->close();
?>
