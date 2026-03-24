<?php
session_start();
session_unset();
session_destroy();

// This will clear the cookie
setcookie("last_login", "", time() - 3600);

header("Location: index.php");
exit;
