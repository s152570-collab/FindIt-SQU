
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

                </td>

                <td>
                    <a href="item-details.php?id=<?php echo (int) $row["item_id"]; ?>">
                        <?php echo clean($row["name"]); ?>
                    </a>
                </td>

                <td>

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
