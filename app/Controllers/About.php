<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index(): string
    {
        $data = [
            '_view' => 'pages/about',
            'active_page' => 'about'
        ];
        
        return view('layouts/main',$data);
    }
}
