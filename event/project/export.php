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
$sql = "SELECT * FROM projects";
$result = $conn->query($sql);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="events.csv"');

$output = fopen('php://output', 'w');
// Header row
fputcsv($output, ['Project ID', 'Project Name', 'Client / Company Name', 'Project Manager', 'Start Date', 'End Date / Deadline', 'Project Status', 'Description']);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['pname'],
            $row['cname'],
            $row['pmanager'],
            $row['sdate'],
            $row['edate'],
            $row['status'],
            $row["pdescription"]
        ]);
    }
}

fclose($output);
$conn->close();
?>
