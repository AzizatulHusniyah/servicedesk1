<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
   public function buku(){
        $data = array(
            'title' => 'buku'
        );
        return view('buku');
    } //
}
