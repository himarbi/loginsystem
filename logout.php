<?php
require_once "auth.php";

logout_user();

header("Location: login.html");
exit;
?>
