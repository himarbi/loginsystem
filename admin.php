<?php
require_once "auth.php";
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Admin Page</title>
</head>
<body>
    <h1>Admin Dashboard</h1>

    <p>
        Welcome, Admin
        <?php
        echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8");
        ?>.
    </p>

    <p>You have permission to access this administrator page.</p>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>
