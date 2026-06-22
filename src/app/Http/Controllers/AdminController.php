<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
      return  view('admin.index');
    }

    public function buttons(){
        return view('admin.buttons');
    }
    public function cards(){
        return view('admin.cards');
    }
    public function utilitiesColor(){
        return view('admin.utilities-color');
    }  
    public function utilitiesBorder(){
        return view('admin.utilities-border');
    }
    public function charts(){
        return view('admin.charts');
    }
    public function tables(){
        return view('admin.tables');
    }
    public function animation(){
        return view('admin.utilities-animation');
    }
    public function other(){
        return view('admin.utilities-other');
    }
    public function error404(){
        return view('admin.404');
    }
    public function blank(){
        return view('admin.blank');
    }
    public function login(){
        return view('admin.login');
    }
    public function forgotPass(){
        return view('admin.forgot-password');
    }
    public function register(){
        return view('admin.register');
    }    
}
