<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function render(): string
    {
        return view('pages/home', ['greatests' => model('ProductModel')->getGreatests(true, 3)]);
    }

    public function renderAbout(): string
    {
        return view('pages/about');
    }
}
