
<?php
require_once "include/config.php";
require_once "include/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: questionnaire.html");
    exit;
}
// read the values
    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $rating = filter_var($_POST["rating"] ?? "", FILTER_VALIDATE_INT);
    $comments = trim($_POST["comments"] ?? "");
    $heard = $_POST["heard"] ?? "";
    $recommend = filter_var($_POST["recommend"] ?? "", FILTER_VALIDATE_INT);
//check the values
$errors = array();
    if ($name == "" || $email == "" || $comments == "") {
        $errors[]="Please complete all required fields.";
    }

    if ($email!=="" && (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/@(student\.)?squ\.edu\.om$/i', $email))) {
       $errors[]="Please enter a valid SQU email.";
    }

    if (strlen($name) > 100 || strlen($email) > 100 ||
        mb_strlen($comments) > 500) {
        $errors[]="Input is too long.";
    }

    if ($phone != "" && !preg_match('/^[0-9]{8}$/', $phone)) {
        $errors[]="Please enter a valid phone number.";
    }

    if ($rating === false || $rating < 1 || $rating > 5) {
       $errors[]="Please select a valid rating.";
    }

    if ($recommend === false || $recommend < 0 || $recommend > 10) {
        $errors[]="Invalid recommendation score.";
    }

    $selected = $_POST["features"] ?? array();

    $allowed = array("browse", "report", "contact", "dashboard");

    if (!is_array($selected) || array_diff($selected, $allowed)) {
        $errors[]="Invalid website features.";
        $selected = array();
    }

    $features = implode(", ", array_unique($selected));

    $sources = array("", "friend", "social", "poster", "class", "other");

    if (!in_array($heard, $sources, true)) {
        $errors[]="Invalid option.";
    }
    // show page title
    $pageTitle = "Feddback";
    include "include/header.php";
    echo '<div class="container">';
    if(count($errors)>0){
        echo '<h1  class="h3 mb-3">We could not save your feedback</h1>';
        showErrors($errors);
        echo '<a class="btn btn-primary" href="javascript:history.back()">Go back</a>';
    }else{
    $sql = "INSERT INTO feedback
            (name, email, phone, rating, comments,
             features, heard, recommend)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sssisssi",
        $name, $email, $phone, $rating,
        $comments, $features, $heard, $recommend);

    if (mysqli_stmt_execute($stmt)) {
        echo '<div class="alert alert-success"><strong>Thank you for your feedback!</strong></div>';
        showReceivedData(array(
            "Name" => $name,
            "Email" => $email,
            "Phone" => ($phone ==="") ? "Not given" : $phone,
            "Rating (1-5)" => $rating,
            "Feature used" => ($features ==="") ? "Not given" : $features,
            "How you heard" => ($heard ==="") ? "Not given" : $heard,
            "Recommend (0-10)" => $recommend,
            "Comments" => $comments,
        ));
        // select the 5 newest feedback
        echo '<h1 class="h4 mt-4 mb-3">Latest feedback</h1>';
        $latest = mysqli_query($conn,"SELECT name,rating,comments FROM feedback ORDER BY feedback_id DESC LIMIT 5");
        echo '<div class="table-responsive"><table class="table table-bordered table-striped bg-white">';
        echo '<thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Rating</th>
            <th>Comments</th>
        </tr>
        </thead>
        <tbody>';
        while($row = mysqli_fetch_assoc($latest))
            {
                echo '<tr><td>'.e($row["name"]).'</td><td>'.e($row["rating"]).' /5 </td><td>'.e($row["comments"]).'</td></tr>';
            }
            echo '</tbody></table></div>';
        echo '<br><a class="btn btn-primary" href="questionnaire.html">Back to Questionnaire</a>';
    }else{
        echo '<div class="alert alert-danger">Unable to save feedback. Please type again.</div>';
    }

    mysqli_stmt_close($stmt);
}
echo '</div>';
include "include/footer.php";
mysqli_close($conn);

