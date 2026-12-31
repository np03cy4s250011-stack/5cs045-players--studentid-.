<?php
require 'connect.php';
$pageTitle = 'exam_player';
$table     = 'exam_player';
$pk        = 'player_ID';
$col1      = 'player_name';
$label1    = 'age';
$col2      = 'city_id'; 

if (isset($_GET['delete'])) {
    $del = $conn->prepare("DELETE FROM $table WHERE $pk = :id");
    $del->execute([':id' => $_GET['delete']]);
    header('Location: index.php');
    exit;
}

$editRow = null;
if (isset($_GET['edit'])) {
    $find = $conn->prepare("SELECT * FROM $table WHERE $pk = :id");
    $find->execute([':id' => $_GET['edit']]);
    $editRow = $find->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newId = $_POST['id'];
    $oldId = $_POST['old_id'];
    $val1  = $_POST[$col1];
    $val2  = $_POST[$col2];

    if ($oldId !== '') {
        $upd = $conn->prepare(
            "UPDATE $table SET $pk = :new_id, $col1 = :val1, $col2 = :val2 WHERE $pk = :old_id"
        );
        $upd->execute([
            ':new_id' => $newId,
            ':val1'   => $val1,
            ':val2'   => $val2,
            ':old_id' => $oldId,
        ]);
    } else {
        $ins = $conn->prepare(
            "INSERT INTO $table ($pk, $col1, $col2) VALUES (:id, :val1, :val2)"
        );
        $ins->execute([
            ':id'   => $newId,
            ':val1' => $val1,
            ':val2' => $val2,
        ]);
    }

    header('Location: index.php');
    exit;
}

$stmt = $conn->query("SELECT * FROM $table");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

function esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($pageTitle) ?></title>
</head>
<body>

    <h1><?= esc($pageTitle) ?></h1>

    <form method="POST" action="index.php">
        <input type="hidden" name="old_id" value="<?= $editRow ? esc($editRow[$pk]) : '' ?>">

        <label>ID:</label>
        <input type="number" name="id" value="<?= $editRow ? esc($editRow[$pk]) : '' ?>" required>

        <label><?= esc($label1) ?>:</label>
        <input type="text" name="<?= esc($col1) ?>" value="<?= $editRow ? esc($editRow[$col1]) : '' ?>" required>

        <label><?= esc($label2) ?>:</label>
        <input type="<?= esc($col2Type) ?>" name="<?= esc($col2) ?>" value="<?= $editRow ? esc($editRow[$col2]) : '' ?>" required>

        <button type="submit"><?= $editRow ? 'Update' : 'Add' ?></button>
        <?php if ($editRow): ?>
            <a href="index.php">Cancel</a>
        <?php endif; ?>
    </form>

    <br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th><?= esc($label1) ?></th>
                <th><?= esc($label2) ?></th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= esc($row[$pk]) ?></td>
                    <td><?= esc($row[$col1]) ?></td>
                    <td><?= esc($row[$col2]) ?></td>
                    <td>
                        <a href="index.php?edit=<?= esc($row[$pk]) ?>">Edit</a> |
                        <a href="index.php?delete=<?= esc($row[$pk]) ?>" onclick="return confirm('Delete this row?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>