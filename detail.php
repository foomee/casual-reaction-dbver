<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";

// URLから作品IDを取得
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// IDの検証
if ($id === false || $id === null || $id <= 0) {
    exit("不正な作品IDです。");
}

// 作品データを取得
$sql = "SELECT * FROM works WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":id", $id, PDO::PARAM_INT);

$stmt->execute();

$work = $stmt->fetch(PDO::FETCH_ASSOC);

// 作品が存在しない場合
if (!$work) {
    exit("作品が見つかりません。");
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($work["title"]) ?> | Casual Reaction</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main class="container work-detail">

        <!-- 作品タイトル -->
        <h1 class="work-title"><?= h($work["title"]) ?></h1>

        <!-- 動画プレーヤー -->
        <section class="video-section">
            <div class="video-player">
                <!-- 後から動画プレーヤーを実装 -->
            </div>
        </section>

        <!-- 作品説明 -->
        <p><?= h($work["description"]) ?></p>

    </main>

</body>
</html>