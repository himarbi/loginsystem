<?php
require_once "auth.php";
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome to your Dashboard</h1>

    <p>
        Hello,
        <?php
        echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8");
        ?>!
    </p>

    <p>
        Your role:
        <?php
        echo htmlspecialchars($_SESSION["role"], ENT_QUOTES, "UTF-8");
        ?>
    </p>

    <?php if ($_SESSION["role"] === "admin"): ?>
        <p><a href="admin.php">Open Admin Page</a></p>
    <?php endif; ?>

    <p><a href="logout.php">Logout</a></p>
</body>
</html>
