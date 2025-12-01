<?php
session_start();
if (isset($_POST['email']) && isset($_POST['password'])) {
    // Simulate successful login (replace with real authentication logic)
    $_SESSION['email'] = $_POST['email'];
    header('Location: link.php');
    exit;
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* Reset default margin and padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Page layout */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #ffffff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Centered form container */
        div {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        /* Heading */
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        /* Label-like headings */
        h3 {
            font-size: 16px;
            color: #555;
            margin-bottom: 8px;
        }

        /* Input fields */
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
        }

        /* Focus effect */
        input:focus {
            border-color: #3498db;
            outline: none;
        }

        /* Submit button */
        button {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        /* Link */
        a {
            color: #3498db;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Footer text */
        div>div {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div>
        <h1>Login</h1>
        <form method="POST" name="login" action="loginVerification.php">
            <h3>Email:</h3>
            <input type="text" name="email" placeholder="Email" required>
            <h3>Password:</h3>
            <input type="password" name="password" minlength="6"
                title="Password must be at least 6 characters" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <div>
            Don't have an account? <a href="index.php">Sign up here</a>
        </div>
    </div>
</body>

</html>