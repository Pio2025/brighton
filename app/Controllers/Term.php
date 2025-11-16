<?php

namespace App\Controllers;

class Term extends BaseController
{
    public function index(): string
    {
        $data = [
            '_view' => 'pages/term',
            'active_page' => 'term'
        ];
        
        $this->session->set('active_page','term');
        
        return view('layouts/main',$data);
    }
}
