<?php
session_start();
if (!isset($_SESSION['email'])) {
  header('Location: login.php');
  exit;
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="back.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #ffffff);
            margin: 0;
            padding: 0;
        }

        form {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th,td {
            background-color: #4CAF50;
            color: white;
        }

        td a {
            text-decoration: none;
            font-weight: bold;
            display: block;
        }

        /* Responsive design */
        @media (max-width: 600px) {
            th, td {
                padding: 8px;
            }

            table {
                font-size: 14px;
            }
        }
        .container {
    display: flex;
    justify-content: space-between;   /* space between heading and button */
    align-items: center;              /* vertical alignment */
    padding: 16px 20px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
}

/* Center the heading text inside its own space */
.container h1 {
    margin: 0 auto;                   /* centers text horizontally */
    font-size: 1.8rem;
    font-weight: 700;
    color: #111827;
    text-align: center;
    flex: 1;                          /* takes full width so text stays centered */
}

/* Button style */
.container a input[type="button"] {
    -webkit-appearance: none;
    appearance: none;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    color: #ffffff;
    background-color: #ef4444; /* Red */
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.08s ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.10);
}

.container a input[type="button"]:hover {
    background-color: #dc2626;
}

.container a input[type="button"]:active {
    transform: translateY(1px);
}

/* Mobile responsive */
@media (max-width: 520px) {
    .container {
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }
    .container a input[type="button"] {
        width: 100%;
    }
}

    </style>
</head>
<body>
<div class="container">
    <h1>Welcome to the Dashboard</h1>
    <a href="./logout.php"><input type="button" value="logout"></a>
</div>
    <form action="login.php">
        <table>
            <tr>
                <th><a href="./event/form.php">Event Form</a></th>
                <th><a href="./employee/form.php">Employees Form</a></th>
                <th><a href="./department/form.php">Departments Form</a></th>
                <th><a href="./project/form.php">Project Form</a></th>
            </tr>
            <tr>
                <td><a href="./event/get.php">Event Data</a></td>
                <td><a href="./employee/get.php">Employees Data</a></td>
                <td><a href="./department/get.php">Departments Data</a></td>
                <td><a href="./project/get.php">Project Data</a></td>
            </tr>
        </table>
    </form>
    <footer>
        <div class="bottom-nav">
        <a href="login.php"><input type="button" value="Back"></a>
</div>
    </footer>



</body>
</html>
