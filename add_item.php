<?php
session_start();
require_once "include/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION["user_id"])) {
        die("Please log in before submitting a report.");
    }

    $user_id = $_SESSION["user_id"];
    $name = trim($_POST["item_name"] ?? "");
    $category = $_POST["category"] ?? "";
    $type = $_POST["report_type"] ?? "";
    $location = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $status = "Open";
    $image = NULL;

    if ($type == "lost") {
        $date = $_POST["date_lost"] ?? "";
        $type = "Lost";
    } elseif ($type == "found") {
        $date = $_POST["date_found"] ?? "";
        $type = "Found";
    } else {
        die("Invalid report type.");
    }

    if ($name == "" || $category == "" ||
        $location == "" || $date == "" ||
        $description == "" || empty($_POST["confirm"])) {
        die("Please complete all required fields.");
    }

    // Upload item photo
    if (isset($_FILES["photo"]) &&
        $_FILES["photo"]["error"] != UPLOAD_ERR_NO_FILE) {

        if ($_FILES["photo"]["error"] != UPLOAD_ERR_OK ||
            $_FILES["photo"]["size"] > 5000000) {
            die("Invalid photo upload.");
        }

        $allowed = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        $mime = mime_content_type($_FILES["photo"]["tmp_name"]);

        if (!isset($allowed[$mime])) {
            die("Please upload a JPG, PNG or WebP image.");
        }

        $image = "images/" . uniqid("item_") . "." . $allowed[$mime];

        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $image)) {
            die("Photo upload failed.");
        }
    }

    // Insert the report into the database
    $sql = "INSERT INTO items
    (user_id, name, category, type, location, date,
    image, description, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "issssssss",
        $user_id, $name, $category, $type,
        $location, $date, $image,
        $description, $status);

    if (mysqli_stmt_execute($stmt)) {
        echo "Item reported successfully!";
    } else {
        echo "Unable to submit the report.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
