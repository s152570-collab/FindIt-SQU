<?php

// marks one of my items as Returned

session_start();
require_once "include/config.php";

if(!isset($_SESSION["user_id"])){
    exit("PLease log in first");
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    // check the security token from the buttin's from
    if(empty($_SESSION["csrf_token"])||
    !hash_equals($_SESSION["csrf_token"],$_POST["csrf_token"] ?? "")){
        exit("Invalid request.");
    }

    $item_id = (int) ($_POST["item_id"] ?? 0);
    $user_id = (int) $_SESSION["user_id"];

    if($item_id <=0){
        exit("Invaid item,");
    }

    $stmt = mysqli_prepare($conn,"UPDATE items SET status= 'Returned' WHERE item_id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt,"ii",$item_id,$user_id);
    mysqli_stmt_execute($stmt);
    $changed = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if($changed >0){
        header("Location: item_list.php?updated=1");
    }else{
        header("Location: item_list.php?error=1");
    }
    exit();

}
header("Location: item_list.php");
exit();