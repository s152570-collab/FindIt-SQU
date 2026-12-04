
<?php
require_once "include/config.php";

$keyword = trim($_GET["q"] ?? "");
$category = $_GET["cat"] ?? "";
$type = $_GET["item_type"] ?? "all";
$since = $_GET["since"] ?? "";

$search = "%" . $keyword . "%";

$sql = "SELECT * FROM items
        WHERE (name LIKE ? OR description LIKE ? OR location LIKE ?)
        AND (? = '' OR LOWER(category) = ?)
        AND (? = 'all' OR LOWER(type) = ?)
        AND (? = '' OR date >= ?)
        ORDER BY date DESC";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sssssssss",
    $search, $search, $search,
    $category, $category,
    $type, $type,
    $since, $since);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($result);

function clean($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse | FindIt@SQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg bg-dark sticky-top" data-bs-theme="dark">
        <div class="container-fluid">

            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.html">
                <img src="images/logo.png" alt="FindIT@SQU Logo" width="50" height="50" class="rounded">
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
                    <li class="nav-item"><a href="brows.php" class="nav-link active" aria-current="page">Browse and Search Items</a></li>
                    <li class="nav-item"><a href="lost.html" class="nav-link">Lost Items</a></li>
                    <li class="nav-item"><a href="found.html" class="nav-link">Found Items</a></li>
                    <li class="nav-item"><a href="Rprt-lost.html" class="nav-link">Report Lost Item</a></li>
                    <li class="nav-item"><a href="Report-found.html" class="nav-link">Report Found Item</a></li>
                    <li class="nav-item"><a href="item-details.html" class="nav-link">Item Details</a></li>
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

    <main class="container flex-grow-1 py-4">

        <h2 class="mb-3">Browse and Search Items</h2>

        <p>
            Looking for something you lost? Here you can browse
            items that have been reported lost or found around SQU.
        </p>

        <p class="mb-4">
            Check the item's description, location, and date
            to see if it matches what you are looking for.
        </p>

        <div class="row g-4">

            <!-- Search form -->
            <div class="col-12 col-lg-6">

                <form id="searchForm"
                    class="card card-body shadow-sm h-100"
                    action="brows.php" method="get">

                    <h3 class="h5 mb-3">Search items</h3>

                    <div class="mb-3">

                        <label for="q" class="form-label">Keyword</label>

                        <input type="text" id="q" name="q"
                            class="form-control"
                            placeholder="e.g. phone, key, backpack"
                            value="<?php echo clean($keyword); ?>">

                    </div>

                    <div class="mb-3">

                        <label for="cat" class="form-label">Category</label>

                        <select id="cat" name="cat" class="form-select">

                            <option value="">-- All categories --</option>

                            <?php
                            $categories = [
                                "electronics" => "Electronics",
                                "keys" => "Keys",
                                "bag" => "Bags",
                                "clothing" => "Clothing",
                                "documents" => "Documents",
                                "other" => "Other"
                            ];

                            foreach ($categories as $value => $label) {
                            ?>

                            <option value="<?php echo clean($value); ?>"
                                <?php if ($category == $value) echo "selected"; ?>>
                                <?php echo clean($label); ?>
                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <span class="form-label d-block">Type</span>

                        <div class="form-check form-check-inline">

                            <input class="form-check-input"
                                type="radio" name="item_type"
                                id="t-all" value="all"
                                <?php if ($type == "all") echo "checked"; ?>>

                            <label class="form-check-label" for="t-all">All</label>

                        </div>

                        <div class="form-check form-check-inline">

                            <input class="form-check-input"
                                type="radio" name="item_type"
                                id="t-lost" value="lost"
                                <?php if ($type == "lost") echo "checked"; ?>>

                            <label class="form-check-label" for="t-lost">Lost</label>

                        </div>

                        <div class="form-check form-check-inline">

                            <input class="form-check-input"
                                type="radio" name="item_type"
                                id="t-found" value="found"
                                <?php if ($type == "found") echo "checked"; ?>>

                            <label class="form-check-label" for="t-found">Found</label>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label for="since" class="form-label">Item date since</label>

                        <input type="date" id="since" name="since"
                            class="form-control"
                            value="<?php echo clean($since); ?>">

                    </div>

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-dark">
                            Search
                        </button>

                        <a href="brows.php" class="btn btn-outline-secondary">
                            Clear
                        </a>

                    </div>

                </form>

            </div>

            <!-- Report new item -->
            <div class="col-12 col-lg-6">

                <div class="card card-body shadow-sm h-100">

                    <h3 class="h5 mb-3">Add a new item</h3>

                    <p>
                        Have you lost or found something on campus?
                        Submit a report using one of the options below.
                    </p>

                    <div class="d-grid gap-3">

                        <a href="Rprt-lost.html" class="btn btn-danger">
                            Report Lost Item
                        </a>

                        <a href="Report-found.html" class="btn btn-success">
                            Report Found Item
                        </a>

                    </div>

                    <p class="text-muted mt-3">
                        You must log in before submitting a report.
                    </p>

                </div>

            </div>

        </div>

        <!-- Dynamic items table -->
        <div class="table-responsive mt-4">

            <table class="table table-striped table-bordered table-hover align-middle bg-white">

                <caption class="caption-top fw-bold fs-5">
                    Reported Items
                </caption>

                <thead class="table-dark text-center">

                    <tr>
                        <th>Category</th>
                        <th>Photo</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Where</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($total > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td><?php echo clean($row["category"]); ?></td>

                                <td class="text-center">

                                    <?php if (!empty($row["image"]) &&
                                        preg_match('/^images\/[A-Za-z0-9_.-]+\.(jpg|jpeg|png|webp)$/i', $row["image"])) { ?>

                                        <img src="<?php echo clean($row["image"]); ?>"
                                            alt="Item photo"
                                            width="70"
                                            class="img-fluid rounded">

                                    <?php } else { ?>

                                        No photo

                                    <?php } ?>

                                <td>
    <a href="item-details.php?id=<?php echo (int) $row["item_id"]; ?>">
        <?php echo clean($row["name"]); ?>
    </a>
</td>

                                    <?php if (strtolower($row["type"]) == "lost") { ?>

                                        <span class="badge text-bg-danger">Lost</span>

                                    <?php } else { ?>

                                        <span class="badge text-bg-success">
                                            <?php echo clean($row["type"]); ?>
                                        </span>

                                    <?php } ?>

                                </td>

                                <td><?php echo clean($row["location"]); ?></td>

                                <td><?php echo clean($row["date"]); ?></td>

                                <td><?php echo clean($row["description"]); ?></td>

                                <td><?php echo clean($row["status"] ?? "Open"); ?></td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                No matching items found.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

                <tfoot>

                    <tr class="table-secondary fw-bold">

                        <td colspan="6">Total items shown</td>

                        <td colspan="2">
                            <?php echo $total; ?>
                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-4">

        <p class="mb-1">
            &copy; 2026 FindIT@SQU. All rights reserved.
        </p>

        <p class="mb-0">

            <a href="about.html" class="link-light">About Us</a> |
            <a href="contact.html" class="link-light">Contact Us</a> |
            <a href="mailto:findit@squ.edu.om" class="link-light">findit@squ.edu.om</a>

        </p>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
