<?php

// receives the login form
//=============================================================
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
require_once "include/config.php";
require_once "include/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$email = clean(isset($_POST["email"]) ? $_POST["email"] : "");
$password = isset($_POST["password"]) ? $_POST["password"] : "";

// look for a user with this email
$stmt = $conn->prepare("SELECT user_id,name,password FROM users WHERE email =?");
$stmt->bind_param("s",$email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// verfiy password
$loginOk = ($user && password_verify($password,$user["password"]));
if($loginOk){
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$pageTitle = "Login";
include "include/header.php";
?>
<div class="container mt-4">
<?php
if($loginOk){
    echo'<div class="alert alert-success"><strong>Welcome,'.e($user["name"]).'!</strong> You are logged in </div>';
    echo '<a class="btn btn-primary me-2" href = "dashboard.php">Go to my dashboard</a>';
    echo '<a class="btn btn-outline-secondary" href="item_list.php">See all items</a>';

}else{
    echo '<div class="alert alert-danger"><strong>Login failed.</strong> The email or the password is not correct. </div>';
    echo '<a class="btn btn-primary" href="login.html">Try again</a>';

}
?>
</div>
<?php
include "include/footer.php";
?>
