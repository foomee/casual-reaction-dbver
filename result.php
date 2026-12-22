<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";

// 作品IDを取得
$work_id = $id;

// 投稿データを取得
$sql = "SELECT *
        FROM reaction_posts
        WHERE work_id = :work_id
        ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":work_id", $work_id, PDO::PARAM_INT);

$stmt->execute();

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// 投稿に紐づくリアクションを取得
$sql = "SELECT
            reaction_posts.id AS post_id,
            reaction_items.reaction
        FROM reaction_posts
        INNER JOIN reaction_items
            ON reaction_posts.id = reaction_items.post_id
        WHERE reaction_posts.work_id = :work_id";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":work_id", $work_id, PDO::PARAM_INT);

$stmt->execute();

$reaction_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 投稿IDごとにリアクションをまとめる
$reactions_by_post = [];

foreach ($reaction_items as $item) {
    $post_id = $item["post_id"];
    $reaction = $item["reaction"];

    $reactions_by_post[$post_id][] = $reaction;
}

// リアクションを集計
$sql = "SELECT
            reaction_items.reaction,
            COUNT(*) AS total
        FROM reaction_items
        INNER JOIN reaction_posts
            ON reaction_items.post_id = reaction_posts.id
        WHERE reaction_posts.work_id = :work_id
        GROUP BY reaction_items.reaction
        ORDER BY total DESC";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(":work_id", $work_id, PDO::PARAM_INT);

$stmt->execute();

$reaction_results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- リアクション集計 -->
<?php if (empty($reaction_results)): ?>

    <p>まだリアクションはありません。</p>

<?php else: ?>

    <div class="reaction-summary">

        <?php foreach ($reaction_results as $result): ?>

            <div class="reaction-count">
                <span><?= h($result["reaction"]) ?></span>
                <span><?= h($result["total"]) ?></span>
            </div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<!-- 投稿一覧 -->
<div class="reaction-list">

    <?php foreach ($posts as $post): ?>

        <div class="reaction-card">

            <!-- リアクション -->
            <p class="reaction-card-emojis">
                <?= h(implode(" ", $reactions_by_post[$post["id"]] ?? [])) ?>
            </p>

            <!-- コメント -->
            <p class="reaction-card-comment">
                <?= h($post["comment"]) ?>
            </p>

            <!-- 投稿日時 -->
            <p class="reaction-card-date">
                <?= h($post["created_at"]) ?>
            </p>

        </div>

    <?php endforeach; ?>

</div>