<?php
require_once "include/config.php";

function clean($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
// Read what the user types in the search from

$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");
$type = trim($_GET["type"] ?? "");
$keyword = "%" . $search . "%";

$sql = "SELECT * FROM items
        WHERE (name LIKE ?
        OR category LIKE ?
        OR location LIKE ?
        OR description LIKE ?)
        ";
$types = "ssss";
$params = array($keyword,$keyword,$keyword,$keyword);

if($category !== ""){
    $sql .=" AND category =?";
    $types .="s";
    $params[] = $category;
}
if($type === "Lost" || $type === "Found"){
    $sql .=" AND type =?";
    $types .="s";
    $params[] = $type;
}

$sql .= " ORDER BY date DESC";

// Run the query
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,$types, ...$params);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Browse Items | FindIt@SQU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="index.html">
                <img src="images/logo.png"
                    width="50" height="50"
                    alt="FindIt Logo">
                FindIt@SQU
            </a>

            <div class="navbar-nav">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link active" href="brows.php">Browse Items</a>
                <a class="nav-link" href="Rprt-lost.html">Report Lost</a>
                <a class="nav-link" href="Report-found.html">Report Found</a>
                <a class="nav-link" href="dashboard.php">My Dashboard</a>
            </div>

        </div>
    </nav>

    <main class="container py-5">

        <h1 class="mb-3">Browse and Search Items</h1>

        <p>Search for lost and found items on campus.</p>

        <form action="brows.php" method="get" class="d-flex flex-wrap gap-2 mb-4">

            <input type="text"
                name="search"
                class="form-control"
                placeholder="Search by name, category or location"
                value="<?php echo clean($search); ?>">
                <select name = "category" class="form-select w-auto">
                    <option value = "">All categories</option>
                    <?php
                    $cats = array("keys"=> "Keys","bag"=>"Bag or wallet","electronics"=>"Electronics",
                    "clothing"=>"Clothing","documents"=>"Documents or ID card","other"=>"Other");
                    foreach($cats as $value => $label){
                        $sel = ($category === $value) ? " selected": "";
                        echo '<option value="'.clean($value).'"'.$sel.'>'.clean($label).'</option>';
                    }
                    ?>
</select>
<select name="type" class="form-select w-auto">
    <option value="">Lost and found</option>
    <option value="Lost"<?php if($type ==="Lost") echo" selected"; ?>>Lost</option>
    <option value="Found"<?php if($type ==="Found") echo" selected"; ?>>Found</option>
</select>
            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <a href="brows.php" class="btn btn-secondary">
                Clear
            </a>

        </form>

        <p>Total items: <?php echo $total; ?></p>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Category</th>
                        <th>Photo</th>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th>Location</th>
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
                                        preg_match('/^images\/[A-Za-z0-9_. -]+\.(jpg|jpeg|png|webp)$/i', $row["image"])) { ?>

                                        <img src="<?php echo clean($row["image"]); ?>"
                                            alt="Item photo"
                                            width="70"
                                            class="img-fluid rounded">

                                    <?php } else { ?>

                                        No photo

                                    <?php } ?>

                                </td>

                                <td>
                                    <a href="item-details.php?id=<?php echo (int) $row["item_id"]; ?>">
                                        <?php echo clean($row["name"]); ?>
                                    </a>
                                </td>

                                <td>

                                    <?php if (strtolower($row["type"]) == "lost") { ?>

                                        <span class="badge text-bg-danger">
                                            Lost
                                        </span>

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

            </table>

        </div>

    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        &copy; 2026 FindIt@SQU. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
