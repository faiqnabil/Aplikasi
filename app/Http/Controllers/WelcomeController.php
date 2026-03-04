<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View; 

class WelcomeController extends Controller
{
    public function hello() {
        return "Hello World";
    }

    public function greeting(): View {
        return view('blog.hello')
            ->with('name', 'Faiq')
            ->with('occupation', 'Astronaut');
    }
}