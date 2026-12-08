
<?php
session_start();
require_once "include/config.php";

$item_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$item_id || $item_id < 1) {
    header("Location: brows.php");
    exit();
}

$sql = "SELECT * FROM items WHERE item_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $item_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    exit('Item not found. <a href="brows.php">Back to Browse</a>');
}

function clean($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Details | FindIt@SQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-dark sticky-top" data-bs-theme="dark">
        <div class="container-fluid">

            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.html">
                <img src="images/logo.png" alt="FindIT@SQU Logo"
                    width="50" height="50" class="rounded">
                <span>FindIT@SQU</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainMenu">

                <ul class="navbar-nav ms-auto mb-2 mb-xl-0">

                    <li class="nav-item"><a href="index.html" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="brows.php" class="nav-link">Browse and Search Items</a></li>
                    <li class="nav-item"><a href="lost.html" class="nav-link">Lost Items</a></li>
                    <li class="nav-item"><a href="found.html" class="nav-link">Found Items</a></li>
                    <li class="nav-item"><a href="Rprt-lost.html" class="nav-link">Report Lost Item</a></li>
                    <li class="nav-item"><a href="Report-found.html" class="nav-link">Report Found Item</a></li>
                    <li class="nav-item"><a href="dashboard.php" class="nav-link">My Dashboard</a></li>
                    <li class="nav-item"><a href="about.html" class="nav-link">About Us</a></li>
                    <li class="nav-item"><a href="contact.html" class="nav-link">Contact Us</a></li>
                    <li class="nav-item"><a href="login.html" class="nav-link">Login</a></li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="position-relative text-center text-white">

        <img src="images/welcome.png" alt="Welcome"
            class="w-100 object-fit-cover" height="280">

        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>

        <div class="position-absolute top-50 start-50 translate-middle w-100 px-3">
            <h1 class="display-4 fw-bold mb-0">FindIt@SQU</h1>
        </div>

    </header>

    <main class="flex-grow-1 py-5">

        <div class="container">

            <h2 class="mb-3">Item Details</h2>

            <p>
                View the information about this reported item.
            </p>

            <p>
                <a href="brows.php">&larr; Back to results</a>
            </p>

            <div class="row g-4">

                <!-- Item information -->
                <div class="col-lg-6">

                    <?php if (!empty($item["image"]) &&
                        preg_match('/^images\/[A-Za-z0-9_.-]+\.(jpg|jpeg|png|webp)$/i', $item["image"])) { ?>

                        <img class="img-fluid rounded border mb-3"
                            src="<?php echo clean($item["image"]); ?>"
                            alt="<?php echo clean($item["name"]); ?>"
                            width="220">

                    <?php } else { ?>

                        <p class="text-muted">No photo available.</p>

                    <?php } ?>

                    <h3 class="h4">

                        <?php echo clean($item["name"]); ?>

                        <?php if (strtolower($item["type"]) == "lost") { ?>

                            <span class="badge text-bg-danger">Lost</span>

                        <?php } else { ?>

                            <span class="badge text-bg-success">Found</span>

                        <?php } ?>

                    </h3>

                    <p class="mb-3">
                        <?php echo clean($item["description"]); ?>
                    </p>

                    <dl class="row">

                        <dt class="col-sm-4">Category</dt>
                        <dd class="col-sm-8">
                            <?php echo clean($item["category"]); ?>
                        </dd>

                        <dt class="col-sm-4">Location</dt>
                        <dd class="col-sm-8">
                            <?php echo clean($item["location"]); ?>
                        </dd>

                        <dt class="col-sm-4">Date</dt>
                        <dd class="col-sm-8">
                            <?php echo clean($item["date"]); ?>
                        </dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">
                            <?php echo clean($item["status"] ?? "Open"); ?>
                        </dd>

                    </dl>

                </div>

                <!-- Contact form -->
                <div class="col-lg-6">

                    <form class="needs-validation card card-body shadow-sm"
                        method="post"
                        action="contact_finder.php"
                        novalidate>

                        <h2 class="h4">Contact the reporter</h2>
                        <input type="hidden" name="item_id" value="<?php echo (int) $item["item_id"]; ?>">
<input type="hidden" name="csrf_token" value="<?php echo clean($_SESSION["csrf_token"] ?? ""); ?>">

                        
                        <div class="row g-3 mt-1">

                            <div class="col-12">

                                <label for="oname" class="form-label">
                                    Your name *
                                </label>

                                <input type="text" id="oname"
                                    name="owner_name"
                                    class="form-control" required>

                            </div>

                            <div class="col-12">

                                <label for="oemail" class="form-label">
                                    Your university email *
                                </label>

                                <input type="email" id="oemail"
                                    name="owner_email"
                                    class="form-control" required>

                            </div>

                            <div class="col-12">

                                <label for="ophone" class="form-label">
                                    Phone (optional)
                                </label>

                                <input type="tel" id="ophone"
                                    name="owner_phone"
                                    class="form-control"
                                    pattern="[0-9]{8}">

                            </div>

                            <div class="col-12">

                                <label for="msg" class="form-label">
                                    Your message *
                                </label>

                                <textarea id="msg"
                                    name="message"
                                    class="form-control"
                                    placeholder="Provide information about the item."
                                    rows="4" required></textarea>

                            </div>

                            <div class="col-12">

                                <div class="form-check">

                                    <input type="checkbox"
                                        id="meet"
                                        class="form-check-input"
                                        name="agree_public_meeting"
                                        value="yes" required>

                                    <label class="form-check-label" for="meet">
                                        I will meet in a public place.
                                    </label>

                                </div>

                            </div>

                            <div class="col-12">

                                <button type="submit"
                                    class="btn btn-primary">
                                    Send message
                                </button>

                            </div>

                            <div class="col-12">

                                <p class="small text-muted mb-0">
                                    Messaging is currently unavailable.
                                </p>

                            </div>

                        </div>

                    </form>

                    <div class="alert alert-info mt-3 mb-2">

                        <strong>Safety tip:</strong>
                        Meet in a public place and avoid sharing
                        sensitive personal information.

                        <button type="button"
                            class="btn btn-link p-0 align-baseline"
                            data-bs-toggle="modal"
                            data-bs-target="#safetyModal">
                            Read more
                        </button>

                    </div>

                    <a href="contact.html">Report this post</a>

                </div>

            </div>

        </div>

        <!-- Safety Modal -->
        <div class="modal fade" id="safetyModal"
            tabindex="-1"
            aria-labelledby="safetyTitle"
            aria-hidden="true">

            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">

                        <h2 class="modal-title fs-5" id="safetyTitle">
                            Safety tips
                        </h2>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>

                    </div>

                    <div class="modal-body">

                        <ul class="mb-0">
                            <li>Meet in a public place.</li>
                            <li>Only share necessary information.</li>
                            <li>Never send ID numbers or card details.</li>
                        </ul>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-primary"
                            data-bs-dismiss="modal">
                            Got it
                        </button>

                    </div>

                </div>
            </div>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">

        <div class="container">

            <p class="mb-1">
                &copy; 2026 FindIT@SQU. All rights reserved.
            </p>

            <p class="mb-0 small">
                <a href="about.html" class="link-light">About Us</a> |
                <a href="contact.html" class="link-light">Contact Us</a> |
                <a href="mailto:findit@squ.edu.om" class="link-light">findit@squ.edu.om</a>
            </p>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
