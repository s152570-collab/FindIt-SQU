<?php

// show all items from the database
// Uses class Item, an array of objects and function (displayItemTable)

require_once "includes/config.php";
require_once "includes/functions.php";

// SELECT all rows, newest first
$result = $conn->query("SELECT * FROM items ORDER BY item_date DESC, id DESC");

// put every row in an array of item objects
$items = array();
while($row = $result->fetch_assoc()){ // fetch_assoc() returns one row as an associative array
    $items[] = rowTOItem($row);
}

$pageTitle = "All Items";
include "includes/header.php";
?>
<h1 class="h3 mb-3">All lost and found items</h1>

<?php if(isset($_GET["updated"])) { ?>
    <div class="alert alert-success">The item was marked as  returned.</div>
<?php } ?>
<?php

displayItemsTable($items, true); // the function loops over the array and prints the table (with the action buttons)
include "includes/footer.php";
?>
