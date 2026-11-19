<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(){
        return view('test');
    }
}
