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
    <h1>Employee Data</h1>
    <a href="../link.php"><input type="button" value="Home"></a>
    <a href="../logout.php"><input type="button" value="logout"></a>
    <a href="export.php"><input type="button" value="Export"></a>
    </div>
    <div class="table-container">
    <table>
        <tr>
            <th>Employee ID</th>
            <th>Full Name</th>
            <th>Date of Birth</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Address</th>
            <th>Designation</th>
            <th>Salary</th>
            <th>Date of Joining</th>
            <th>Aadhar Number / ID Proof</th>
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
            $sql = "DELETE FROM employees WHERE id = ?";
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
        $sql = "SELECT * FROM employees";
        $result = $conn->query($sql);

        
        // Update data
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("UPDATE employees SET ename=?, dob=?, gender=?, email=?, pnumber=?, address=?, designation=?, salary=?, joining_date=?, aadhar=? WHERE id=?");
            $stmt->bind_param("ssssssssssi", $_POST['ename'], $_POST['dob'], $_POST['gender'], $_POST['email'], $_POST['pnumber'], $_POST['address'], $_POST['designation'], $_POST['salary'], $_POST['joining_date'], $_POST['aadhar'], $id);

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
                echo "<td>" . $row["ename"] . "</td>";
                echo "<td>" . $row["dob"] . "</td>";
                echo "<td>" . $row["gender"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["pnumber"] . "</td>";
                echo "<td>" . $row["address"] . "</td>";
                echo "<td>" . $row["designation"] . "</td>";
                echo "<td>" . $row["salary"] . "</td>";
                echo "<td>" . $row["joining_date"] . "</td>";
                echo "<td>" . $row["aadhar"] . "</td>";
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
