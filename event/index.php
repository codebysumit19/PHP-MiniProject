<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Basic reset for margin and padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styles */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #ffffff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Container to center the form */
        div {
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }

        h3 {
            font-size: 16px;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
        }

        input[type="password"]:focus,
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #3498db;
            outline: none;
        }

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

        a {
            color: #3498db;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Styling for login link */
        div>div {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div>
        <h1>Sign Up</h1>
        <form method="POST" action="sign.php">
            <h3>Username:</h3>
            <input type="text" name="userName" pattern="[A-Za-z\s]+"
                title="Only letters and spaces allowed" placeholder="Username" required>
            <h3>Email:</h3>
            <input type="email" name="email" placeholder="Email" required>
            <h3>Password:</h3>
            <input type="password" name="password" minlength="6"
                title="Password must be at least 6 characters" placeholder="Password" required>
            <h3>Confirm Password:</h3>
            <input type="password" placeholder="Confirm Password" minlength="6"
                title="Password must be at least 6 characters" required>
            <button type="submit">Sign Up</button>
        </form>
        <div>
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>

</html>