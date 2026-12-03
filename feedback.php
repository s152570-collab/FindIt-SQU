
<?php
require_once "include/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $rating = filter_var($_POST["rating"] ?? "", FILTER_VALIDATE_INT);
    $comments = trim($_POST["comments"] ?? "");
    $heard = $_POST["heard"] ?? "";
    $recommend = filter_var($_POST["recommend"] ?? "", FILTER_VALIDATE_INT);

    if ($name == "" || $email == "" || $comments == "") {
        exit("Please complete all required fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/@(student\.)?squ\.edu\.om$/i', $email)) {
        exit("Please enter a valid SQU email.");
    }

    if (strlen($name) > 100 || strlen($email) > 100 ||
        mb_strlen($comments) > 500) {
        exit("Input is too long.");
    }

    if ($phone != "" && !preg_match('/^[0-9]{8}$/', $phone)) {
        exit("Please enter a valid phone number.");
    }

    if ($rating === false || $rating < 1 || $rating > 5) {
        exit("Please select a valid rating.");
    }

    if ($recommend === false || $recommend < 0 || $recommend > 10) {
        exit("Invalid recommendation score.");
    }

    $selected = $_POST["features"] ?? [];

    $allowed = ["browse", "report", "contact", "dashboard"];

    if (!is_array($selected) || array_diff($selected, $allowed)) {
        exit("Invalid website features.");
    }

    $features = implode(", ", array_unique($selected));

    $sources = ["", "friend", "social", "poster", "class", "other"];

    if (!in_array($heard, $sources, true)) {
        exit("Invalid option.");
    }

    $sql = "INSERT INTO feedback
            (name, email, phone, rating, comments,
             features, heard, recommend)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sssisssi",
        $name, $email, $phone, $rating,
        $comments, $features, $heard, $recommend);

    if (mysqli_stmt_execute($stmt)) {
        echo "Thank you for your feedback!";
        echo '<br><a href="questionnaire.html">Back to Questionnaire</a>';
    } else {
        echo "Unable to save feedback.";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>
