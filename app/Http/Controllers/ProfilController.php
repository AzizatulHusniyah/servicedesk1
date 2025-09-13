<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function profil(){
        $data = array(
            'title' => 'Profil'
        );
        return view('profil');
    }//
}
