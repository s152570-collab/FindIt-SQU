
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
    empty($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
    exit("Invalid request.");
}

$_SESSION = [];

session_destroy();

header("Location: login.html");
exit();
?>
