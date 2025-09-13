<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function menu(){
        $data = array(
            'title' => 'menu'
        );
        return view('menu');
    }//
}
