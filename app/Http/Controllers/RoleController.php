<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
   public function role(){
        $data = array(
            'title' => 'role'
        );
        return view('role');
    } //
}
