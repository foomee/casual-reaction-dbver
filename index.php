<?php

require_once __DIR__ . "/get_works.php";
require_once __DIR__ . "/functions.php";

?>

<?php foreach ($works as $work): ?>

    <article>
        <h2><?= h($work["title"]) ?></h2>
        <p><?= h($work["description"]) ?></p>
    </article>

<?php endforeach; ?>