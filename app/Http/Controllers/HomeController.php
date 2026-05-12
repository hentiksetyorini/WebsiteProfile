<?php

namespace App\Http\Controllers;


class HomeController extends Controller
{
    function index(){
        return view ('home');
    }

    function about(){
        return view ('about');
    }

    function contact(){
        return view('contact');
    }
}
