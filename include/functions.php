<?php
// functions.php contains small helper functions used by many pages
// ============================================================
require_once __DIR__ . "/../classes/Item.php";

// Make text safe before printing it in HTML
// e.g. convert < to &lt; so a user cannot inject HTML or JavaScript into our pages.
// Browser displays them as plain text instead of interpreting them as HTML.
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}


// Remove spaces at the start and the end of a text
function clean($value){
    return trim((string) $value);
}

//
function rowToItem($row)
{
    return new Item(
        $row["item_id"],
        $row["name"],
        $row["category"],
        $row["type"],
        $row["location"],
        $row["date"],
        $row["image"],
        $row["description"],
        $row["status"]
    );
}

// prints HTML table from an Item ARRAY
//  $items       = the array of Item objects
//  $showActions = true adds a "Mark as returned" button for each row
//
function displayItemsTable($items,$showActions=false)
{
    // nothing to show
    if(count($items)===0){
        echo '<div class="alert alert-info">No items found.</div>';
        return;
    }
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered table-striped align-middle text-center bg-white">';
    echo '<caption class="caption-top fw-bold fs-5 text-start">Reported items</caption>';
    echo '<thead class ="table-dark"><tr>';
    echo '<th>ID</th>
    <th>Photo</th>
    <th>Item</th>
    <th>Category</th>
    <th>Type</th>
    <th>Where</th>
    <th>Date</th>
    <th>Status</th>';
    if($showActions){
        echo '<th>Action</th>';
    }
    echo '</tr></thead><tbody>';
    // one table row for each object in the array
    foreach($items as $item){
        echo '<tr>';
        echo '<td>'.e($item->getId()).'</td>';

        // when the item has a photo, show it. Otherwise, show a dash.
        if(!empty($item->getImage())){
            echo '<td><img src = "'.e($item->getImage()).'"alt="'.e($item->getName()).'"width="80" height="60" class="img-thumbnail object-fit-cover"></td>';
        }else{
                echo '<td>-</td>';
            }

            echo '<td>'. e($item->getName()).'</td>';
            echo '<td>'. e(ucfirst($item->getCategory())).'</td>'; // ucfirst() makes the first letter uppercase
            echo '<td>'. e($item->getType()).'</td>';
            echo '<td>'. e($item->getLocation()).'</td>';
            echo '<td>'. e($item->getFormattedDate()).'</td>';

            // print a green badge for Active items, and a grey badge for Returned items
            if($item->isReturned()){
                echo '<td>
                <span class="badge text-bg-secondary">Returned</span>
                </td>';
            }else{
                echo '<td>
                <span class="badge text-bg-success">Active</span>
                </td>';
            }

            if($showActions){
                if($item->isReturned()){
                    echo '<td>Done</td>';
                }else{
                    // make small form with a button to mark the item as returned
                    echo '<td>
                    <form action="update_item.php" method="post" class="m-0">
                        <input type="hidden" name="id" value="'.e($item->getId()).'">
                        <button type = "submit" class="btn btn-sm btn-outline-success">Mark as returned</button>
                    </form>
                    </td>';
                }
            }
            echo '</tr>';
        
    }
    // Footer with total number if items
    $first = $showActions ? 7 : 6;
    echo '</tbody><tfoot class="table-group-divider">
    <tr class="table-light fw-bold">';
    echo '<td colspan="'.$first.'">Total items</td><td colspan="2">'.count($items).'</td>';
    echo '</tr></tfoot></table></div>';
}

// display the data submitted by the form in a table. $pairs is an associative array of key-value pairs
//
function showReceivedData($pairs)
{
    echo '<div class = "table-responsive"><table class="table table-bordered bg-white">';
   echo '<thead class="table-dark">
   <tr>
   <th>Field</th>
   <th>Value</th></tr></thead><tbody>';
   foreach($pairs as $label=>$value){
    echo '<tr><th scope = "row" class="table-light">'.e($label).'</th><td>'.nl2br(e($value)).'</td></tr>'; // nl2br() converts newlines to <br> so that the browser shows them as line breaks
   }
   echo '</tbody></table></div>';
}

// Display form validation errors in a Bootstrap alert box. $errors is an array of error messages.
function showErrors($errors)
{
    echo '<div class="alert alert-danger">
    <strong>Please fix the following:</strong>
    <ul class="mb-0">';
    foreach($errors as $message)
        {
            echo '<li>'.e($message).'</li>';
        }
    echo '</ul></div>';
}
