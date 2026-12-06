<?php
session_start();
require_once "include/config.php";
require_once "include/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: rprt-lost.html");
    exit;
}
$errors = array();
    if (!isset($_SESSION["user_id"])) {
        $errors[]="Please log in before submitting a report.";
    }

    $user_id = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;
    $name = trim($_POST["item_name"] ?? "");
    $category = $_POST["category"] ?? "";
    $type = $_POST["report_type"] ?? "";
    $location = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $status = "Open";
    $image = NULL;
$reportType = $_POST["report_type"] ?? "";
$date = "";
    if ($reportType == "lost") {
        $date = $_POST["date_lost"] ?? "";
        $type = "Lost";
    } elseif ($reportType == "found") {
        $date = $_POST["date_found"] ?? "";
        $type = "Found";
    } else {
        $errors[]="Invalid report type.";
    }
    $allowedCategories = array("keys", "bag", "electronics", "clothing", "documents", "other");
if($name === "" || strlen($name)>100){
    $errors[] = "The item name is required (max 100 character)";
}
if(!in_array($category,$allowedCategories,true)){
    $errors[] = "Please choose a valid category";
}
if($location === "" || strlen($location)>100){
    $errors[]="The place is required (maximum 100 characters).";
}
if($description === "" || strlen($location) > 500){
        $errors[] = "The description is required (maximum 500 characters).";
}
if(empty($_POST["confirm"])){
        $errors[] = "You must confirm that the information is correct.";
}
// the date must be real
$dateObject = DateTime::createFromFormat("Y-m-d",$date);
if(!$dateObject || $dateObject->format("Y-m-d") !== $date) {
    $errors[] = "Please enter a valid date.";
} elseif ($date > date("Y-m-d")) {
    $errors[] = "The date cannot be in the future.";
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
    $pageTitle = "Report";
    include "include/header.php";
    echo '<div class="container">';
if(count($errors)>0){
    echo '<h1 class="h3 mb-3">We could not save your report</h1>';
    showErrors($errors);
    if ($user_id === 0) {
        echo '<a class="btn btn-primary me-2" href="login.html">Log in</a>';
    }
    echo '<a class="btn btn-outline-secondary" href="javascript:history.back()">Go back</a>';
}else{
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
        $newId = mysqli_insert_id($conn);
        echo '<div class="alert alert-success"><strong>Thank you!</strong> Your ' . e(strtolower($type)) . ' item report was saved.</div>';
        echo '<h1 class="h4 mb-3">What we saved</h1>';
        showReceivedData(array(
            "Report number" => $newId,
            "Type"          => $type,
            "Item name"     => $name,
            "Category"      => $category,
            "Place"         => $location,
            "Date"          => $date,
            "Description"   => $description,
            "Photo"         => ($image === NULL) ? "No photo" : $image,
            "Status"        => $status
        ));
     echo '<a class="btn btn-primary me-2" href="dashboard.php">Go to my dashboard</a>';
        echo '<a class="btn btn-outline-secondary" href="brows.php">Browse items</a>';
    } else {
        echo '<div class="alert alert-danger">Unable to submit the report. Please try again.</div>';
    }
    mysqli_stmt_close($stmt);
}
    echo '</div>';
    include "include/footer.php";
    mysqli_close($conn);

?>
