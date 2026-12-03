<?php
require_once "include/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = $_POST["subject"] ?? "";
    $message = trim($_POST["message"] ?? "");

    if ($name == "" || $email == "" ||
        $subject == "" || $message == "") {
        exit("Please complete all required fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/@(student\.)?squ\.edu\.om$/i', $email)) {
        exit("Please enter a valid SQU email.");
    }

    if (strlen($name) > 100 || strlen($email) > 100 ||
        strlen($message) > 5000) {
        exit("Input is too long.");
    }

    $subjects = ["question", "report-post",
                 "website_issue", "other"];

    if (!in_array($subject, $subjects, true)) {
        exit("Invalid subject.");
    }

    $sql = "INSERT INTO contacts
            (name, email, subject, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ssss",
        $name, $email, $subject, $message);

    if (mysqli_stmt_execute($stmt)) {
        echo "Message sent successfully!";
        echo '<br><a href="contact.html">Back to Contact Us</a>';
    } else {
        echo "Unable to send message.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
