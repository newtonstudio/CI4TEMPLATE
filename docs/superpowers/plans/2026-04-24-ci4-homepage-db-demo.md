# CI4 首頁資料庫串接示範 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** 讓全新 CI4 專案的首頁從 MySQL `ci4template.news` 讀取並顯示資料,以冒煙測試驗證 PHP / CI4 / MySQL 三件事都串起來了。

**Architecture:** 用 CI4 內建的 Migration 建表、Seeder 塞範例資料、Model 封裝 news 資料存取、修改既有 `Home::index` 讓它從 `NewsModel` 撈資料並丟到新的 `home` view 渲染。

**Tech Stack:** PHP 8.2+、CodeIgniter 4、MySQL 8(經 XAMPP)、CI4 spark CLI。

**前置條件(使用者端已完成):**
- `.env` 已填好 `database.default.*`,`app.baseURL = 'http://ci4template2.test/'`
- MySQL 資料庫 `ci4template` 已存在
- MySQL 使用者 `ci4template` 已手動建立於 phpMyAdmin,密碼為 `/BhFg(cva8**depF`,對該 DB 具 SELECT/INSERT/UPDATE/DELETE/CREATE/ALTER/DROP/INDEX 權限
- 本機 vhost `ci4template2.test` 指向 `public/`(Apache)
- 已跑過 `composer install`(`system/` 與 `vendor/` 可用)

**Spark 執行方式:** 所有 `php spark ...` 指令皆在專案根目錄 `/Applications/XAMPP/xamppfiles/htdocs/CI4TEMPLATE/` 執行,以 XAMPP 的 PHP 為準:
`/Applications/XAMPP/xamppfiles/bin/php spark ...`

---

## File Structure

- **Create** `app/Database/Migrations/2026-04-24-000001_CreateNewsTable.php` — 建 `news` 表的 migration
- **Create** `app/Database/Seeds/NewsSeeder.php` — 塞 3 筆範例資料的 seeder
- **Create** `app/Models/NewsModel.php` — news 資料存取 Model
- **Create** `app/Views/home.php` — 新的首頁 view,列出 news
- **Modify** `app/Controllers/Home.php` — 改為撈 news 並渲染 `home` view

每個檔案職責單一:migration 管 schema、seeder 管範例資料、model 管資料存取、view 管呈現、controller 管流程編排。

---

## Task 1: 建 Migration(news 表)

**Files:**
- Create: `app/Database/Migrations/2026-04-24-000001_CreateNewsTable.php`

- [ ] **Step 1: 建立 migration 檔**

建立檔案 `app/Database/Migrations/2026-04-24-000001_CreateNewsTable.php`,內容:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNewsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
            ],
            'content' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('news');
    }

    public function down()
    {
        $this->forge->dropTable('news');
    }
}
```

- [ ] **Step 2: 跑 migration**

在專案根目錄執行:

```bash
/Applications/XAMPP/xamppfiles/bin/php spark migrate
```

預期輸出包含類似字樣:
```
Running all new migrations...
Running: (App) 2026-04-24-000001_App\Database\Migrations\CreateNewsTable
Done migrations.
```

- [ ] **Step 3: 驗證資料表已建立**

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u ci4template -p'/BhFg(cva8**depF' ci4template -e "DESCRIBE news;"
```

預期輸出 5 個欄位:`id`(int unsigned, PRI, auto_increment)、`title`(varchar 200)、`content`(text)、`created_at`(datetime, YES)、`updated_at`(datetime, YES)。

- [ ] **Step 4: 先不 commit**

本專案尚無首個 commit,留到 Task 7 全部做完後再一次建立 initial commit。

---

## Task 2: 建 NewsModel

**Files:**
- Create: `app/Models/NewsModel.php`

- [ ] **Step 1: 建立 Model 檔**

建立檔案 `app/Models/NewsModel.php`:

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table            = 'news';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['title', 'content'];
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}
```

- [ ] **Step 2: 用 spark 確認 Model 能正常 instantiate**

在專案根目錄執行:

```bash
/Applications/XAMPP/xamppfiles/bin/php -r "require 'vendor/autoload.php'; \$app = require 'app/Config/Paths.php';" 2>&1 | head -5
```

(這只是確認 autoload 沒壞;若無輸出 or 只印出 PHP 警告之外的錯誤才代表有問題。)

真正的煙霧測試會在 Task 3 跑 seeder 時觸發 `NewsModel::insert()`,屆時就會驗證 Model 是否能用。

---

## Task 3: 建 Seeder 並塞資料

**Files:**
- Create: `app/Database/Seeds/NewsSeeder.php`

- [ ] **Step 1: 建立 Seeder 檔**

建立檔案 `app/Database/Seeds/NewsSeeder.php`:

```php
<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\NewsModel;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $model = new NewsModel();

        $rows = [
            [
                'title'   => '🎉 網站啟用成功',
                'content' => '如果你看得到這段文字,代表 CodeIgniter 4 已經和 MySQL 資料庫成功連線。',
            ],
            [
                'title'   => '第二則示範消息',
                'content' => '這筆資料由 NewsSeeder 自動建立,用來驗證 Model 的 insert 與自動時間戳都正常運作。',
            ],
            [
                'title'   => '第三則示範消息',
                'content' => '可以用 NewsModel::findAll() 把所有 news 從資料庫撈出來,丟進 view 就是最簡的 MVC 完整鏈路。',
            ],
        ];

        foreach ($rows as $row) {
            $model->insert($row);
        }
    }
}
```

- [ ] **Step 2: 執行 seeder**

```bash
/Applications/XAMPP/xamppfiles/bin/php spark db:seed NewsSeeder
```

預期輸出包含:
```
Seeded: App\Database\Seeds\NewsSeeder
```

- [ ] **Step 3: 驗證資料已塞進去**

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u ci4template -p'/BhFg(cva8**depF' ci4template -e "SELECT id, title, created_at FROM news ORDER BY id;"
```

預期輸出 3 列,`id` 為 1/2/3,`title` 分別為上述 3 筆,`created_at` 非 NULL。

---

## Task 4: 建 home view

**Files:**
- Create: `app/Views/home.php`

- [ ] **Step 1: 建立 view 檔**

建立檔案 `app/Views/home.php`:

```php
<?php
/**
 * @var array $news  array of rows, each row: ['id'=>int,'title'=>string,'content'=>string,'created_at'=>string,'updated_at'=>string]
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
```

- [ ] **Step 2: (本 task 無驗證指令,下個 task 接 controller 後一起驗)**

---

## Task 5: 修改 Home controller

**Files:**
- Modify: `app/Controllers/Home.php`

- [ ] **Step 1: 先看目前內容**

讀 `app/Controllers/Home.php`,確認它目前長得像這樣(CI4 預設):

```php
<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }
}
```

- [ ] **Step 2: 改寫整個檔**

把 `app/Controllers/Home.php` 整個覆蓋為:

```php
<?php

namespace App\Controllers;

use App\Models\NewsModel;

class Home extends BaseController
{
    public function index(): string
    {
        $news = (new NewsModel())->orderBy('id', 'DESC')->findAll();

        return view('home', ['news' => $news]);
    }
}
```

- [ ] **Step 3: (驗證留到 Task 6)**

---

## Task 6: End-to-end 驗證

- [ ] **Step 1: 確認 Apache 有在跑**

```bash
curl -s -o /dev/null -w "%{http_code}\n" http://ci4template2.test/
```

預期:`200`。

如果不是 200 就停下來診斷(XAMPP Apache 沒啟動?vhost 沒指對?`.htaccess` 有問題?),修好再繼續。

- [ ] **Step 2: 用 curl 抓首頁內容**

```bash
curl -s http://ci4template2.test/ | head -60
```

預期輸出要包含以下字樣(擇一檢查即可):
- `✅ 資料庫連線成功`
- `🎉 網站啟用成功`
- `第二則示範消息`
- `第三則示範消息`

- [ ] **Step 3: (可選)瀏覽器實地檢視**

打開 `http://ci4template2.test/`,確認:
- 頁面標題是 `CI4TEMPLATE — 首頁`
- 綠色狀態框顯示「資料庫連線成功 — 以下 3 筆資料...」
- 下方有 3 張卡片,順序是 id DESC(第三則在最上面)
- 沒有 PHP warning / CI4 exception 頁面

若畫面有問題,先看 `writable/logs/` 最新的 log 檔診斷。

---

## Task 7: Initial commit

- [ ] **Step 1: 確認 `.gitignore` 合理**

讀 `.gitignore`,若內容過於簡單(例如只有 `vendor/`),先補齊 CI4 標準忽略項目:

```
/vendor/
/writable/cache/*
/writable/logs/*
/writable/session/*
/writable/uploads/*
/writable/debugbar/*
!/writable/cache/index.html
!/writable/logs/index.html
!/writable/session/index.html
!/writable/uploads/index.html
!/writable/debugbar/index.html
.env
.DS_Store
.idea/
.vscode/
```

注意:`.env` 含密碼,務必在 `.gitignore` 中。`env` (無點) 這個範例檔才 commit。

- [ ] **Step 2: 確認 `.env` 不會被 commit**

```bash
git check-ignore -v .env
```

預期輸出會顯示 `.gitignore:行號:.env    .env`,代表已被忽略。

- [ ] **Step 3: 加所有檔案並 commit**

```bash
git add .gitignore app/ composer.json env phpunit.xml.dist preload.php public/ spark system/ tests/ writable/ docs/ LICENSE README.md
git status
```

確認 staging 區裡**沒有 `.env`**、**沒有 `vendor/`**,然後:

```bash
git commit -m "$(cat <<'EOF'
chore: initial CI4 scaffold with news homepage demo

- CodeIgniter 4 framework skeleton
- News table migration + seeder (3 sample rows)
- NewsModel (timestamps enabled)
- Home controller reads news and renders home view
- Homepage at http://ci4template2.test/ proves DB connectivity

Co-Authored-By: Claude Opus 4.7 (1M context) <noreply@anthropic.com>
EOF
)"
```

- [ ] **Step 4: 確認 commit 成功**

```bash
git log --oneline
```

預期看到一條 initial commit。

---

## 驗收總檢查表

全部 task 完成後,重跑一次確認:

- [ ] `news` 表存在且有 3 筆資料
- [ ] `curl http://ci4template2.test/` 回 200 且內容含「資料庫連線成功」
- [ ] 瀏覽器開首頁看得到 3 張 news 卡片
- [ ] `git log` 有 initial commit
- [ ] `.env` 沒被 commit 進去
