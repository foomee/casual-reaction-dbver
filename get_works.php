<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";

$sql = "SELECT * FROM works";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$works = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php foreach ($works as $work): ?>

    <article>
        <h2><?= h($work["title"]) ?></h2>
        <p><?= h($work["description"]) ?></p>
    </article>

<?php endforeach; ?>