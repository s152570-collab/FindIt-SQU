<?php
session_start();
require_once "include/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

$item_id = (int) ($_GET["id"] ?? 0);
$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM items 
        WHERE item_id = ? AND user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $item_id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    exit("Item not found.");
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item | FindIt@SQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-body-tertiary">

<div class="container py-5">

    <h2 class="mb-4">Edit Item</h2>

    <form action="update_item.php" method="post">

        <input type="hidden" name="item_id"
            value="<?php echo $item_id; ?>">

        <input type="hidden" name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input type="text" name="item_name"
                class="form-control" maxlength="100"
                value="<?php echo htmlspecialchars($item["name"]); ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
                <?php
                $categories = ["keys", "bag", "electronics",
                    "clothing", "documents", "other"];

                foreach ($categories as $category) {
                ?>
                    <option value="<?php echo $category; ?>"
                        <?php if (strtolower($item["category"]) == $category) echo "selected"; ?>>
                        <?php echo ucfirst($category); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location"
                class="form-control" maxlength="100"
                value="<?php echo htmlspecialchars($item["location"]); ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"
                rows="4" required><?php echo htmlspecialchars($item["description"] ?? ""); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Save Changes
        </button>

        <a href="dashboard.php" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
