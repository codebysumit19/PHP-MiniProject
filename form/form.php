<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    
</head>
<body>
    <form method="POST" action="process.php">
        <h1>Registration Form</h1>
        <h2>
            ID:
            <input type="text" name="id" placeholder="Write Your ID" required>
        </h2>
        <h2>
            Name:
            <input type="text" name="username" placeholder="Write Your Name" required>
        </h2>
 
        <h2>
            Email:
            <input type="email" name="email" placeholder="Write Your Email" required>
        </h2>
 
        <h2>
            Password:
            <input type="password" name="password" placeholder="Write Your Password" required>
        </h2>
 
        <input type="submit" value="Register">
    </form>
</body>
</html>