<?php

require_once __DIR__ . "/db.php";

$sql = "INSERT INTO works (
    title,
    description,
    image_path,
    release_date
) VALUES (
    :title,
    :description,
    :image_path,
    :release_date
)";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":title", "テスト作品2");
$stmt->bindValue(":description", "PHPから登録するテスト作品です。");
$stmt->bindValue(":image_path", null, PDO::PARAM_NULL);
$stmt->bindValue(":release_date", "2026-12-21");

$stmt->execute();