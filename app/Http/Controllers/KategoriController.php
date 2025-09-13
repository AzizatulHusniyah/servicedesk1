<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
   public function kategori(){
        $data = array(
            'title' => 'kategori'
        );
        return view('kategori');
    } //
}
