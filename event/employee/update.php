<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #ffffff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8em;
        }

        h2 {
            font-size: 1.1em;
        }

        form {
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            overflow-y: auto;
            max-height: 90vh;
            transition: box-shadow 0.3s ease;
        }

        input[type="text"],
        input[type="date"],
        input[type="email"],
        input[type="number"],
        input[type="tel"],
        input[type="file"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1em;
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        input[type="radio"] {
            margin: 0 8px;
        }

        button {
            background-color: #2E8B57;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1em;
            margin-top: 20px;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #249f60;
            transform: scale(1.02);
        }

        button:active {
            transform: scale(0.98);
        }

        .radio-group {
            display: flex;
            align-items: center;
            margin-top: 5px;
        }

        .radio-group label {
            margin-right: 15px;
            font-size: 1em;
            color: #555;
        }

        /* Responsive design */
        @media (max-width: 600px) {
            form {
                padding: 18px;
                font-size: 14px;
            }

            h1 {
                font-size: 1.5em;
            }

            h2 {
                font-size: 1em;
            }

            button {
                font-size: 1em;
            }
        }
    </style>

</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION['email'])) {
        header('Location: ../login.php');
        exit;
    }



    $conn = new mysqli("localhost", "root", "", "alldata");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (!isset($_GET['id'])) {
        die("No event ID provided.");
    }

    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        die("Event not found!");
    }
    ?>
    <form method="POST" action="get.php">
        <h1>Update Employee Data</h1>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <h2>Full Name:
            <input type="text" name="ename" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" placeholder="Enter full name" value="<?php echo $row['ename']; ?>" required>
        </h2>
        <h2>Date of Birth:
            <input type="date" name="dob" value="<?php echo $row['dob']; ?>" required>
        </h2>
        <h2>Gender:
            <select name="gender" value="<?php echo $row['gender']; ?>" required>
                <option disabled selected>--Select--</option>
                <option>Male</option>
                <option>Female</option>
            </select>
        </h2>
        <h2>Email:
            <input type="email" name="email" placeholder="Enter email" value="<?php echo $row['email']; ?>" required>
        </h2>
        <h2>Phone Number:
            <input type="tel" name="pnumber" min="10" max="13" placeholder="Enter phone number" value="<?php echo $row['pnumber']; ?>" required>
        </h2>
        <h2>Address:
            <input type="text" name="address" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" placeholder="Enter address" value="<?php echo $row['address']; ?>" required>
        </h2>
        <h2>Designation:
            <input type="text" name="designation" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" placeholder="Enter designation" value="<?php echo $row['designation']; ?>" required>
        </h2>
        <h2>Salary:
            <input type="text" name="salary" value="₹" placeholder="Enter salary" value="<?php echo $row['salary']; ?>" required>
        </h2>
        <h2>Date of Joining:
            <input type="date" name="joining_date" value="<?php echo $row['joining_date']; ?>" required>
        </h2>
        <h2>Aadhar Number / ID Proof:
            <input type="text" name="aadhar" placeholder="Write ID proof" value="<?php echo $row['aadhar']; ?>">
        </h2>
        <button>Save Changes</button>
    </form>
</body>

</html>