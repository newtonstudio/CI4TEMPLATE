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
