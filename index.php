<?php

require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/get_works.php";

?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casual Reaction</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="container">
        <h1>作品一覧</h1>

        <div class="work-list">

            <?php foreach ($works as $work): ?>

                <a href="detail.php?id=<?= h($work["id"]) ?>" class="work-card">

                    <div class="work-thumbnail">
                        <?php if ($work["image_path"] !== null): ?>
                            <img
                                src="<?= h($work["image_path"]) ?>"
                                alt="<?= h($work["title"]) ?>"
                            >
                        <?php else: ?>
                            <div class="no-thumbnail">No Image</div>
                        <?php endif; ?>
                    </div>

                    <div class="work-info">
                        <h2><?= h($work["title"]) ?></h2>
                        <p><?= h($work["description"]) ?></p>
                    </div>

                </a>

            <?php endforeach; ?>

        </div>
    </main>
</body>
</html>