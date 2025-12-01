<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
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
            max-width: 600px;
            overflow-y: auto;
            max-height: 90vh;
            transition: box-shadow 0.3s ease;
        }

        input[type="text"],
        input[type="date"],
        input[type="time"] {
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
            margin: 0 10px;
        }

        button {
            background-color: #4CAF50;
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
    $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        die("Event not found!");
    }
    ?>

    <form method="POST" action="get.php">
        <h1>Update Event Data</h1>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <h2>Event Name:
            <input type="text" name="name" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" value="<?php echo $row['name']; ?>" required></p>
        </h2>

        <h2>Address:
            <input type="text" name="address" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" value="<?php echo $row['address']; ?>" required></p>
        </h2>

        <h2>Date:
            <input type="date" name="date" value="<?php echo $row['date']; ?>" required></p>
        </h2>

        <h2>Start Time:
            <input type="time" name="stime" value="<?php echo $row['stime']; ?>" required></p>
        </h2>

        <h2><strong>End Time:
                <input type="time" name="etime" value="<?php echo $row['etime']; ?>" required></p>
        </h2>

        <h2>Type of Event:
            <input type="text" name="type" value="<?php echo $row['type']; ?>" required></p>
        </h2>
        <h2>Event Happened:
            Yes <input type="radio" name="happend" value="Yes" <?php echo $row['happend']; ?> required>
            No <input type="radio" name="happend" value="No" <?php echo $row['happend']; ?> required>
        </h2>

        <button type="submit">Save Changes</button>
    </form>
</body>

</html>