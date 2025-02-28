<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class AuthController extends Controller
{
    public function index()
    {

    }

    public function login()
    {
        if(View::exists('admin.logins')){
            return view('admin.login');    
        }
        else{
            echo 'No View Found';
        }
    }
}
