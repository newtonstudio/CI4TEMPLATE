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
