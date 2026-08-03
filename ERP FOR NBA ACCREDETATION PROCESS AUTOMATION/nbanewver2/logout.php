<?php
session_start(); // Session-ah start panni thaan terminate panna mudiyum

// Ellaa session variables-ayum clear panrom
$_SESSION = array();

// Oru vela session cookies irundha athayum delete panrom
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Session-ah mothama destroy panrom
session_destroy();

// Logout aanathuku apram login page-ku redirect panrom
header("Location: index.php");
exit();
?>