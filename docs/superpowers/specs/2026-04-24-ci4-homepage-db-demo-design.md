# CI4 首頁資料庫串接示範 — 設計文件

日期:2026-04-24

## 目的

全新 CodeIgniter 4 專案的冒煙測試(smoke test):讓首頁從 MySQL 讀取資料並顯示,
以證明 PHP / CI4 framework / MySQL 三件事都已正確串接。

## 範圍

僅為示範,不包含任何商業邏輯、表單、驗證、認證。

## 前置條件(已完成)

- `.env` 已設定 `database.default.*`
- MySQL 資料庫 `ci4template` 已存在
- MySQL 使用者 `ci4template` 已由使用者手動建立於 phpMyAdmin,具備該 DB 權限

## 設計

### 資料表 `news`

由 CI4 Migration 建立:

| 欄位 | 型別 | 說明 |
|---|---|---|
| id | INT UNSIGNED, AUTO_INCREMENT, PK | |
| title | VARCHAR(200), NOT NULL | |
| content | TEXT, NOT NULL | |
| created_at | DATETIME, NULL | CI4 Model 自動維護 |
| updated_at | DATETIME, NULL | CI4 Model 自動維護 |

### Seeder

塞 3 筆示範資料(`title` 皆為中文,例如「網站啟用成功」、「第二則示範消息」等)。

### Model

`App\Models\NewsModel` 繼承 `CodeIgniter\Model`:
- `$table = 'news'`
- `$allowedFields = ['title', 'content']`
- `$useTimestamps = true`

### Controller

修改既有 `App\Controllers\Home::index()`:
- 注入 `NewsModel`
- 撈出全部 news(依 `id DESC`)
- 傳入新 view `home`

### View

新建 `app/Views/home.php`:
- 頂部顯示「✅ 資料庫連線成功」狀態訊息
- 以簡單列表(或卡片)方式顯示每筆 news 的 `title` + `content` + `created_at`
- 樣式以行內 CSS 簡單處理即可,不引入任何 CSS 框架

### 既有 `welcome_message.php`

保留不動(避免動到 framework 預設資產)。

## 驗收條件

1. `php spark migrate` 能成功建立 `news` 表
2. `php spark db:seed NewsSeeder` 能塞入 3 筆資料
3. 瀏覽 `http://ci4template2.test/` 能看到「資料庫連線成功」+ 3 筆 news 列表
4. 頁面沒有 PHP 錯誤或 CI4 exception
