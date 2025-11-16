<?php

namespace App\Controllers;

class Privacy extends BaseController
{
    public function index(): string
    {
        $data = [
            '_view' => 'pages/privacy',
            'active_page' => 'privacy'
        ];
        
        $this->session->set('active_page','privacy');
        
        return view('layouts/main',$data);
    }
}
