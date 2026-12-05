<?php
require_once "include/config.php";
require_once "include/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: contact.html");
    exit;
}
    $name = clean(isset($_POST["fullname"])? $_POST["fullname"] :"");
    $email = clean(isset($_POST["email"]) ? $_POST["email"] : "");
    $subject = clean(isset($_POST["subject"]) ? $_POST["subject"] : "");
    $message = clean(isset($_POST["message"]) ? $_POST["message"] : "");

    //collection of errors
    $errors = array();
    if ($name == "" || $email == "" ||
        $subject == "" || $message == "") {
        $errors[] = "Please complete all required fields.";
    }

    if ($email !== "" && (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/@(student\.)?squ\.edu\.om$/i', $email))) {
        $errors[] = "Please enter a valid SQU email.";
    }

    if (strlen($name) > 100 || strlen($email) > 100 ||
        strlen($message) > 5000) {
        $errors[]="Input is too long.";
    }

    $subjects = ["question", "report-post",
                 "website_issue", "other"];

    if ($subject!==""&& !in_array($subject, $subjects, true)) {
        $errors[] = "Invalid subject.";
    }
    $pageTitle = "Contact US";
    include "include/header.php"
?>
<div class="container mt-4">
    <?php
    if(count($errors)>0){
        echo '<h1 class="h3 mb-3">We could not send Your message</h1>';
        showErrors($errors);
        echo '<a class="btn btn-primary" href="javascript:history.back()">Go back</a>';
    }else{
        

    $sql = "INSERT INTO contacts
            (name, email, subject, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ssss",
        $name, $email, $subject, $message);

    if (mysqli_stmt_execute($stmt)) {
        echo '<div class="alert alert-success"><strong>Message sent successfully!</strong> Thank you for contacting us.</div>';
        showReceivedData(array(
            "Name" => $name,
            "Email" => $email,
            "Subject" => $subject,
            "Message" => $message
        ));
        echo '<a class="btn btn-primary me-2" href="contact.html">Back to Contact Us</a>';
        echo '<a class="btn btn-outline-secondary " href="index.html">Back to Home</a>';
    } else {
        echo '<div class="alert alert-danger"><strong>Error:</strong>  Unable to send message. Please try again later.</div>';
        echo '<a class="btn btn-primary" href="javascript:history.back()">Go back </a>';
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

<?php
include "include/footer.php";
?>
