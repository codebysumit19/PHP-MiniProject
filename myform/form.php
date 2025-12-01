<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="process.php">
    <h1>Registration From</h1>

    <h2>
        ID:
        <input type="text" name="id" placeholder="Write your Id" required >
    </h2>

    <h2>
        Name:
        <input type="text" name="name" placeholder="Write your Name" required >
    </h2>

    <h2>
        Email:
        <input type="email" name="email" placeholder="Write your Email" required >
    </h2>
    <h2>
        Password:
        <input type="password" name="password" placeholder="Write your Password" required >
    </h2>
    
    <button>Submit</button>
    </form>
</body>
</html>