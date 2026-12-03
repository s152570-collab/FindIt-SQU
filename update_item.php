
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

    $name = trim($_POST["item_name"] ?? "");
    $category = $_POST["category"] ?? "";
    $location = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $categories = ["keys", "bag", "electronics",
        "clothing", "documents", "other"];

    if ($item_id <= 0 || $name == "" ||
        $location == "" || $description == "" ||
        !in_array($category, $categories, true) ||
        strlen($name) > 100 || strlen($location) > 100) {
        exit("Please enter valid information.");
    }

    $sql = "UPDATE items
            SET name = ?, category = ?,
                location = ?, description = ?
            WHERE item_id = ? AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ssssii",
        $name, $category, $location,
        $description, $item_id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error updating item.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
