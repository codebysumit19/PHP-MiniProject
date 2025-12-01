<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
    <link rel="stylesheet" href="../get.css">
    <link rel="stylesheet" href="../back.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this event?")) {
                window.location.href = "?id=" + id;
            }
        }

         
    </script>
</head>
<body>
    <div class="container">
    <h1>Project Data</h1>
    <a href="../link.php"><input type="button" value="Home"></a>
    <a href="../logout.php"><input type="button" value="logout"></a>
    <a href="export.php"><input type="button" value="Export"></a>
    </div>
    <div class="table-container">
    <table>
        <tr>
            <th>Project ID</th>
            <th>Project Name</th>
            <th>Client / Company Name</th>
            <th>Project Manager</th>
            <th>Start Date</th>
            <th>End Date / Deadline</th>
            <th>Project Status</th>
            <th>Description</th>
            <th>Update data</th>
            <th>Delete</th>
        </tr>
<div class="bottom-nav">
        <a href="../link.php"><input type="button" value="Back"></a>
</div>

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
            die("Connection failed: " . $conn->connect_error . "</p>");
        }

        // Delete data
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "DELETE FROM projects WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                echo "";
            } else {
                echo "Delete failed : " . $conn->error . "</p>";
            }
            $stmt->close();
        }

        // Display data
        $sql = "SELECT * FROM projects";
        $result = $conn->query($sql);

        
        // Update data
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("UPDATE projects SET pname=?, cname=?, pmanager=?, sdate=?, edate=?, status=?, pdescription=? WHERE id=?");
            $stmt->bind_param("sssssssi", $_POST['pname'], $_POST['cname'], $_POST['pmanager'], $_POST['sdate'], $_POST['edate'], $_POST['status'], $_POST['pdescription'], $id);

            if ($stmt->execute()) {
                echo "<script> window.location='get.php';</script>";
            } else {
                echo "Error updating record: " . $conn->error;
            }
            $stmt->close();
        }
        
            

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["pname"] . "</td>";
                echo "<td>" . $row["cname"] . "</td>";
                echo "<td>" . $row["pmanager"] . "</td>";
                echo "<td>" . $row["sdate"] . "</td>";
                echo "<td>" . $row["edate"] . "</td>";
                echo "<td>" . $row["status"] . "</td>";
                echo "<td>" . $row["pdescription"] . "</td>";
               echo "<td><a href='update.php?id={$row['id']}'><i class='fas fa-edit' style='color: #000000;'></i></a></td>";
               echo "<td><i class='fas fa-trash delete-icon' onclick='confirmDelete(" . $row["id"] . ")'></i></td>";
                echo "</tr>";
                 
            }
        } else {
            echo "<tr><td colspan='9'>No data found</td></tr>";
        }

        $conn->close(); 
        ?>
    </table>
    </div>
</body>
</html>
