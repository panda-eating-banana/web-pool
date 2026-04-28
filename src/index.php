<?php
require __DIR__ . '/includes/db.php';
$stmt = db()->query('SELECT id, firstname, lastname FROM users ORDER BY lastname');
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Pool — Resumes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="landing">
    <main class="landing-main">
        <h1>Web Pool</h1>
        <p>Pick a resume to view or edit.</p>
        <ul class="user-list">
            <?php foreach ($users as $u): ?>
                <li>
                    <span><?= h($u['firstname'] . ' ' . $u['lastname']) ?></span>
                    <a class="btn" href="view.php?user_id=<?= (int)$u['id'] ?>">View</a>
                    <a class="btn btn-secondary" href="edit.php?user_id=<?= (int)$u['id'] ?>">Edit</a>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>
