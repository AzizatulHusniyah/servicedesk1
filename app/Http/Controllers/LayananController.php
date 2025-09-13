<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function layanan(){
        $data = array(
            'title' => 'layanan'
        );
        return view('layanan');
    }//
}
