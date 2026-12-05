<?php

// show all items from the database
// Uses class Item, an array of objects and function (displayItemTable)
session_start();
require_once "include/config.php";
require_once "include/functions.php";
if(empty($_SESSION["csrf_token"])){
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$userId = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

// SELECT all rows, newest first
$result = $conn->query("SELECT * FROM items ORDER BY date DESC, item_id DESC");

// put every row in an array of item objects
$items = array();
while($row = $result->fetch_assoc()){ // fetch_assoc() returns one row as an associative array
    $items[] = rowTOItem($row);
}

$pageTitle = "All Items";
include "include/header.php";
?>
<div class="container">
<h1 class="h3 mb-3">All lost and found items</h1>

<?php if(isset($_GET["updated"])) { ?>
    <div class="alert alert-success">The item was marked as  returned.</div>
<?php } ?>
<?php if(isset($_GET["error"])){?>
    <div class="alert alert-danger">You can only make your own items as returned.</div>
    <?php } ?>
<?php if($userId === 0){?>
    <div class="alert alert-info">Log in to mark your own items as returned.</div>
    <?php } ?>
<?php

displayItemsTable($items, true,$userId); // the function loops over the array and prints the table (with the action buttons)
?>
</div>
<?php
include "include/footer.php";

