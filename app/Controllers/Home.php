<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            '_view' => 'pages/home',
            'active_page' => 'home'
        ];
        
        $this->session->set('active_page','home');
        
        return view('layouts/main',$data);
    }
}
