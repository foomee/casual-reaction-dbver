<?php

require_once __DIR__ . "/db.php";

$sql = "SELECT * FROM works";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$works = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>