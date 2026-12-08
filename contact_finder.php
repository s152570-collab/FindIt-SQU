<?php

// receives the (contact the reporter ) form of item-details.php

session_start();
require_once "include/config.php";
require_once "include/functions.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: brows.php");
    exit;
}

$errors = array();

if(empty($_SESSION["csrf_token"]) || !hash_equals($_SESSION["csrf_token"],$_POST["csrf_token"] ?? "")){
    $errors[] = "Invalid request. Please open the item page again.";
}
if(!isset($_SESSION["user_id"])){
    $errors[]="Please log in before you send a message.";
}
$sender_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] :0;
// the values
$item_id = (int) ($_POST["item_id"] ?? 0);
$name = trim($_POST["owner_name"] ?? "");
$email = trim($_POST["owner_email"] ?? "");
$phone = trim($_POST["owner_phone"] ?? "");
$message = trim($_POST["message"] ?? "");

if($name === "" || strlen($name) >100){
    $errors[] = "Please enter your name";
}
if ( (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/@(student\.)?squ\.edu\.om$/i', $email))) {
        $errors[] = "Please enter a valid SQU email.";
}
if($phone !== "" && !preg_match('/^[0-9]{8}$/',$phone)){
    $errors[] = "The phone number must be 8 digits.";
}
if(strlen($message) < 10 || strlen($message) > 1000){
    $errors[] = "Your message must be 10 to 1000 characters";
}
if(empty($_POST["agree_public_meeting"])){
    $errors[] = "You must agree to meet in a public place.";
}
// the message is about :
$item = false;
if($item_id>0){
    $stmt = mysqli_prepare($conn,"SELECT item_id, name FROM items WHERE item_id = ?");
    mysqli_stmt_bind_param($stmt,"i",$item_id);
    mysqli_stmt_execute($stmt);
    $item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
if(!$item){
    $errors[] = "The item was not found.";
}
// the page
$pageTitle = "Message";
include "include/header.php";
echo '<div class="container">';
if (count($errors)>0){
    echo '<h1 class="h3 mb-3">We could not send Your message</h1>';
    showErrors($errors);
    if($sender_id === 0){
        echo '<a class="btn btn-primary me-2" href="login.html">Log in</a>';

    }
    echo '<a class="btn btn-outline-secondary" href="javascript:history.back()">Go back</a>';
}else{
    $fullMessage = "Name: ".$name."\nEmail: ".$email."\nPhone: ".($phone === ""? "Note given" : $phone)."\n\n".$message;

    $insert = mysqli_prepare($conn,"INSERT INTO messages(item_id,sender_id,message) VALUES (?,?,?)");
    mysqli_stmt_bind_param($insert,"iis",$item_id,$sender_id,$fullMessage);
    if(mysqli_stmt_execute($insert)){
        echo '<div class="alert alert-success"><strong>Message sent successfully!</strong> The person whoe reported the item will see it in their dashboard.</div>';
        showReceivedData(array(
            "Item" => $item["name"],
            "Name" => $name,
            "Email" => $email,
            "Phone" => $phone === ""? "Note given" : $phone,
            "Details" => $message
        ));
        echo '<a class="btn btn-primary " href="brows.php">Back to browse</a>';
    }else{
        echo '<div class="alert alert-danger"><strong>Error:</strong>  Unable to send message. Please try again later.</div>';
    }
    mysqli_stmt_close($insert);
}
echo '</div>';
include "include/footer.php";
mysqli_close($conn);

