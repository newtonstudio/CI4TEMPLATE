<?php
/**
 * @var array $news
 */
?>
<!doctype html>
<html lang="zh-Hant">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CI4TEMPLATE — 首頁</title>
<style>
    body { font-family: -apple-system, "Helvetica Neue", Arial, "PingFang TC", "Microsoft JhengHei", sans-serif;
           max-width: 720px; margin: 2rem auto; padding: 0 1rem; color: #222; line-height: 1.6; }
    h1 { border-bottom: 2px solid #3a7; padding-bottom: .3rem; }
    .status { background: #e6f7ee; border-left: 4px solid #3a7; padding: .75rem 1rem; margin: 1rem 0 2rem;
              border-radius: 4px; }
    .news { border: 1px solid #ddd; border-radius: 6px; padding: 1rem 1.25rem; margin: 1rem 0;
            background: #fafafa; }
    .news h2 { margin: 0 0 .5rem; font-size: 1.15rem; }
    .news time { display: block; color: #888; font-size: .85rem; margin-top: .5rem; }
    .empty { color: #b00; }
</style>
</head>
<body>

<h1>CI4TEMPLATE</h1>

<div class="status">✅ 資料庫連線成功 — 以下 <?= count($news) ?> 筆資料由 MySQL <code>ci4template.news</code> 讀取。</div>

<?php if (empty($news)): ?>
    <p class="empty">⚠️ news 表目前沒有資料。請執行 <code>php spark db:seed NewsSeeder</code>。</p>
<?php else: ?>
    <?php foreach ($news as $row): ?>
        <article class="news">
            <h2><?= esc($row['title']) ?></h2>
            <p><?= esc($row['content']) ?></p>
            <time datetime="<?= esc($row['created_at']) ?>"><?= esc($row['created_at']) ?></time>
        </article>
    <?php endforeach ?>
<?php endif ?>

</body>
</html>
