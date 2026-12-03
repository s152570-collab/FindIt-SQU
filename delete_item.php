<?php
session_start();
require_once "include/config.php";

if (!isset($_SESSION["user_id"])) {
    exit("Please log in first.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        exit("Invalid request.");
    }

    $item_id = (int) ($_POST["item_id"] ?? 0);
    $user_id = $_SESSION["user_id"];

    if ($item_id <= 0) {
        exit("Invalid item.");
    }

    $sql = "DELETE FROM items
            WHERE item_id = ? AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ii",
        $item_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting item.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

