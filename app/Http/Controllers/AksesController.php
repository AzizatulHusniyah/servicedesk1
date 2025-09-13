<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AksesController extends Controller
{
    public function akses(){
        $data = array(
            'title' => 'Hakakses'
        );
        return view('akses');
    }////
}
