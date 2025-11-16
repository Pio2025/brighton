<?php

namespace App\Controllers;

class Services extends BaseController
{
    public function index(): string
    {
        $data = [
            '_view' => 'pages/services',
            'active_page' => 'services'
        ];
        
        return view('layouts/main',$data);
    }
}
