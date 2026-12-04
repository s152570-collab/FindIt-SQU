<?php

// show all items from the database
// Uses class Item, an array of objects and function (displayItemTable)

require_once "include/config.php";
require_once "include/functions.php";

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
<h1 class="h3 mb-3">All lost and found items</h1>

<?php if(isset($_GET["updated"])) { ?>
    <div class="alert alert-success">The item was marked as  returned.</div>
<?php } ?>
<?php

displayItemsTable($items, true); // the function loops over the array and prints the table (with the action buttons)
include "includes/footer.php";
?>
