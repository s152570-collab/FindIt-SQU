<?php
session_start();
require_once "include/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION["user_id"];
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$sql = "SELECT * FROM items WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FindIt@SQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-dark sticky-top" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.html">
                <img src="images/logo.png" alt="FindIT@SQU Logo" width="50" height="50" class="rounded">
                <span>FindIT@SQU</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-xl-0">
                    <li class="nav-item"><a href="index.html" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="brows.html" class="nav-link">Browse and Search Items</a></li>
                    <li class="nav-item"><a href="lost.html" class="nav-link">Lost Items</a></li>
                    <li class="nav-item"><a href="found.html" class="nav-link">Found Items</a></li>
                    <li class="nav-item"><a href="Rprt-lost.html" class="nav-link">Report Lost Item</a></li>
                    <li class="nav-item"><a href="Report-found.html" class="nav-link">Report Found Item</a></li>
                    <li class="nav-item"><a href="item-details.html" class="nav-link">Item Details</a></li>
                    <li class="nav-item"><a href="dashboard.php" class="nav-link active">My Dashboard</a></li>
                    <li class="nav-item"><a href="about.html" class="nav-link">About Us</a></li>
                    <li class="nav-item"><a href="contact.html" class="nav-link">Contact Us</a></li>
                    <li class="nav-item"><a href="login.html" class="nav-link">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="position-relative text-center text-white">
        <img src="images/welcome.png" alt="Welcome" class="w-100 object-fit-cover" height="280">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>
        <div class="position-absolute top-50 start-50 translate-middle w-100 px-3">
            <h1 class="display-4 fw-bold mb-0">My Dashboard</h1>
        </div>
    </header>

    <!-- Dashboard -->
    <main class="flex-grow-1 py-5">
        <div class="container">

            <h2 class="mb-3">Your posts and their status.</h2>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center bg-white">

                    <caption class="caption-top fw-bold fs-5 text-start">
                        My posts
                    </caption>

                    <thead class="table-dark">
                        <tr>
                            <th rowspan="2" class="align-middle">Items</th>
                            <th colspan="2">Details</th>
                            <th rowspan="2" class="align-middle">Status</th>
                            <th rowspan="2" class="align-middle">Action</th>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <th>Item date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($total == 0) { ?>
                            <tr>
                                <td colspan="5">You have not reported any items yet.</td>
                            </tr>
                        <?php } ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>
                                <td><?php echo htmlspecialchars($row["name"]); ?></td>

                                <td><?php echo htmlspecialchars($row["type"]); ?></td>

                                <td><?php echo htmlspecialchars($row["date"]); ?></td>

                                <td>
                                    <span class="badge text-bg-secondary">
                                        <?php echo htmlspecialchars($row["status"] ?? "Open"); ?>
                                    </span>
                                </td>

                                
<td>
    <a href="edit_item.php?id=<?php echo (int) $row["item_id"]; ?>"
        class="btn btn-warning btn-sm">Edit</a>

    <form action="delete_item.php" method="post"
        class="d-inline"
        onsubmit="return confirm('Are you sure you want to delete this item?');">

        <input type="hidden" name="item_id"
            value="<?php echo (int) $row["item_id"]; ?>">

        <input type="hidden" name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <button type="submit" class="btn btn-danger btn-sm">
            Delete
        </button>

    </form>
</td>

                            </tr>

                        <?php } ?>

                    </tbody>

                    <tfoot class="table-group-divider">
                        <tr class="table-light fw-bold">
                            <td colspan="3">Total posts</td>
                            <td colspan="2"><?php echo $total; ?></td>
                        </tr>
                    </tfoot>

                </table>
            </div>

            <h2 class="mb-3 mt-5 h4">Messages about my items</h2>

            <ul class="list-group mb-4">
                <li class="list-group-item">
                    Messages are not connected yet.
                </li>
            </ul>

            <a class="btn btn-primary me-2" href="Report-found.html">New post</a>

            
<form action="logout.php" method="post" class="d-inline">

    <input type="hidden" name="csrf_token"
        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

    <button type="submit" class="btn btn-outline-secondary">
        Log out
    </button>

</form>


        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="mb-1">&copy; 2026 FindIT@SQU. All rights reserved.</p>

            <p class="mb-0 small">
                <a href="about.html" class="link-light">About Us</a> |
                <a href="contact.html" class="link-light">Contact Us</a> |
                <a href="mailto:findit@squ.edu.om" class="link-light">findit@squ.edu.om</a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/validation.js"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
