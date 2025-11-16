<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index(): string
    {
        $this->boutique();
    }
    
    public function boutique(){
        $data = [
            '_view' => 'pages/boutique',
            'active_page' => 'about'
        ];
        
        return view('layouts/main',$data);
    }
    
    public function portfolio(){
        $data = [
            '_view' => 'pages/portfolio',
            'active_page' => 'portfolio'
        ];
        
        return view('layouts/main',$data);
    }
    
    public function services(){
        $data = [
            '_view' => 'pages/services',
            'active_page' => 'services'
        ];
        
        return view('layouts/main',$data);
    }
    
    public function team(){
        $data = [
            '_view' => 'pages/team',
            'active_page' => 'team'
        ];
        
        return view('layouts/main',$data);
    }
}
