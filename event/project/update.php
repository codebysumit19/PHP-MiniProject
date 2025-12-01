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
            font-size: 1.8em;
            margin-bottom: 25px;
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
        input[type="number"],
        input[type="url"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1em;
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        textarea {
            resize: none;
            height: 80px;
        }

        input[type="radio"] {
            margin: 0 8px;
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
    $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        die("Event not found!");
    }
    ?>

    <form method="POST" action="get.php">
        <h1>Update Project Data</h1>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <h2>Project Name:
            <input type="text" name="pname" placeholder="Project Name" value="<?php echo $row['pname']; ?>" required>
        </h2>
        <h2>Client / Company Name:
            <input type="text" name="cname" placeholder="Client / Company Name" value="<?php echo $row['cname']; ?>" required>
        </h2>
        <h2>Project Manager Name:
            <input type="text" name="pmanager" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" placeholder="Project Manager Name" value="<?php echo $row['pmanager']; ?>" required>
        </h2>
        <h2>Start Date:
            <input type="date" name="sdate" value="<?php echo $row['sdate']; ?>" required>
        </h2>
        <h2>End Date / Deadline:
            <input type="date" name="edate" value="<?php echo $row['edate']; ?>" required>
        </h2>
        <h2>Project Status:
            <select name="status" value="<?php echo $row['status']; ?>" required>
                <option>--Select--</option>
                <option>Planning</option>
                <option>In Progress</option>
                <option>On Hold</option>
                <option>Completed</option>
            </select>
        </h2>
        <h2>Description:
            <textarea name="pdescription" placeholder="Description" required><?php echo $row['pdescription']; ?></textarea>
        </h2>
        <button type="submit">Submit</button>
    </form>
</body>

</html>