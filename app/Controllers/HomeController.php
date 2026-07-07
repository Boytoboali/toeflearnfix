<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index()
    {
        return view('public/home', [
            'title' => 'TOEFLearn'
        ]);
    }
}