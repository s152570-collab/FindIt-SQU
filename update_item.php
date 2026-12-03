<?php
session_start();
require_once "include/config.php";

if (!isset($_SESSION["user_id"])) {
    exit("Please log in first.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_id = (int) $_POST["item_id"];
    $user_id = $_SESSION["user_id"];
    $name = trim($_POST["item_name"]);
    $category = $_POST["category"];
    $location = trim($_POST["location"]);
    $description = trim($_POST["description"]);

    $sql = "UPDATE items 
            SET name = ?, category = ?, location = ?, description = ?
            WHERE item_id = ? AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ssssii",
        $name, $category, $location,
        $description, $item_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.html");
        exit();
    } else {
        echo "Error updating item.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
