<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: ../login.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../get.css">
    <link rel="stylesheet" href="../back.css">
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
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            overflow-y: auto;
            max-height: 90vh;
            transition: box-shadow 0.3s ease;
        }

        form:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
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
            background-color: #45a049;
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

            h2,
            input {
                padding: 8px;
            }

            form {
                font-size: 14px;
            }
        }


        .container {
            display: flex;
            justify-content: space-between;
            /* space between heading and button */
            align-items: center;
            /* vertical alignment */
            padding: 16px 20px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        }

        /* Center the heading text inside its own space */
        .container h1 {
            margin: 0 auto;
            /* centers text horizontally */
            font-size: 1.8rem;
            font-weight: 700;
            color: #111827;
            text-align: center;
            flex: 1;
            /* takes full width so text stays centered */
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
            background-color: #ef4444;
            /* Red */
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

    <form method="POST" action="send.php">
        <div class="container">
            <h1>Event Form</h1>
            <a href="../link.php"><input type="button" value="Home"></a>
            <a href="../logout.php"><input type="button" value="Logout"></a>
        </div>
        <h2>
            Event Name:
            <input type="text" name="name" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" placeholder="Write your event name" required>
        </h2>
        <h2>
            Event Address:
            <input type="text" name="address" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" placeholder="Write your event address" required>
        </h2>
        <h2>
            Event Date:
            <input type="date" name="date" placeholder="Write your event date" required>
        </h2>
        <h2>
            Event Start Time:
            <input type="time" name="stime" placeholder="Write your event time" required>
        </h2>
        <h2>
            Event End Time:
            <input type="time" name="etime" placeholder="Write your event time" required>
        </h2>
        <h2>
            Type of event:
            <input type="text" name="type" placeholder="Write event type" required>
        </h2>
        <h2>
            Event Happend:
            Yes<input type="radio" name="happend" value="Yes" required>
            No<input type="radio" name="happend" value="No" required>
        </h2>
        <button>Submit</button>
    </form>
    <div class="bottom-nav">
        <a href="../link.php"><input type="button" value="Back"></a>
    </div>
</body>

</html>