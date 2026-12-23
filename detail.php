<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/reactions.php";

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

        <!-- リアクション投稿フォーム -->
        <section class="reaction-form">
            <h2>リアクションを送る</h2>

            <form action="save.php" method="post">

                <p>リアクションを選択してください</p>

                <div class="reaction-options">
                    <?php foreach ($allowed_reactions as $reaction): ?>
                        <label class="reaction-option">
                            <input
                                type="checkbox"
                                name="reactions[]"
                                value="<?= h($reaction) ?>"
                            >
                        <span><?= h($reaction) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <p>コメント（任意）</p>

                <textarea 
                    name="comment" 
                    rows="4" 
                    cols="40" 
                    maxlength="500"
                ></textarea>

                <input
                    type="hidden"
                    name="work_id"
                    value="<?= h($work["id"]) ?>"
                >

                <p>
                    <button type="submit">送信</button>
                </p>

            </form>
        </section>

        <a href="index.php">作品一覧に戻る</a>

        <!-- リアクション表示 -->
        <section class="reaction-area">
            <h2>リアクション</h2>

            <?php require "result.php"; ?>
        </section>

        <a href="index.php">作品一覧に戻る</a>

    </main>

</body>
</html>