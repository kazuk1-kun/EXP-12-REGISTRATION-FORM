<?php include("db.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Experiment 12 - User Registration</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">
    <h2>User Registration</h2>

    <form action="process_register.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
