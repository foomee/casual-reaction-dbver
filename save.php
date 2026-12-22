<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/reactions.php";

// POSTデータを取得
$reactions = $_POST["reactions"] ?? [];
$comment = $_POST["comment"] ?? "";
$work_id = filter_input(INPUT_POST, "work_id", FILTER_VALIDATE_INT);

// 作品IDの形式を確認
if ($work_id === false || $work_id === null || $work_id <= 0) {
    exit("不正な作品IDです。");
}

// 作品の存在を確認
$sql = "SELECT id FROM works WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(":id", $work_id, PDO::PARAM_INT);
$stmt->execute();

if (!$stmt->fetch()) {
    exit("作品が見つかりません。");
}

// リアクションの形式を確認
if (!is_array($reactions)) {
    exit("不正なリアクションです。");
}

// リアクションが1つ以上あるか確認
if (empty($reactions)) {
    exit("リアクションを1つ以上選択してください。");
}

// 送信されたリアクションが許可リストに含まれているか検証
foreach ($reactions as $reaction) {
    if (!is_string($reaction) || !in_array($reaction, $allowed_reactions, true)) {
        exit("許可されていないリアクションです。");
    }
}

// コメントの形式を確認
if (!is_string($comment)) {
    exit("不正なコメントです。");
}


$pdo->beginTransaction();

$sql = "INSERT INTO reaction_posts (
    work_id,
    comment
) VALUES (
    :work_id,
    :comment
)";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":work_id", $work_id, PDO::PARAM_INT);
$stmt->bindValue(":comment", $comment);

$stmt->execute();

$post_id = $pdo->lastInsertId();

$sql = "INSERT INTO reaction_items (
    post_id,
    reaction
) VALUES (
    :post_id,
    :reaction
)";

$stmt = $pdo->prepare($sql);

foreach ($reactions as $reaction) {
    $stmt->bindValue(":post_id", $post_id, PDO::PARAM_INT);
    $stmt->bindValue(":reaction", $reaction);

    $stmt->execute();
}

$sql = "INSERT INTO reaction_items (
    post_id,
    reaction
) VALUES (
    :post_id,
    :reaction
)";

$stmt = $pdo->prepare($sql);

foreach ($reactions as $reaction) {
    $stmt->bindValue(":post_id", $post_id, PDO::PARAM_INT);
    $stmt->bindValue(":reaction", $reaction);

    $stmt->execute();
}

$pdo->commit();


try {
    // トランザクション開始
    $pdo->beginTransaction();

    // reaction_postsへのINSERT

    // 投稿IDの取得
    $post_id = $pdo->lastInsertId();

    // reaction_itemsへのINSERT

    // トランザクション確定
    $pdo->commit();

} catch (PDOException $e) {

    // トランザクションを取り消す
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    exit("投稿の保存に失敗しました。");
}

// 作品ページにリダイレクト
header("Location: detail.php?id=" . $work_id);
exit;