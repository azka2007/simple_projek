<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Advantage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $programs = Program::all();
        $advantages = Advantage::all();
        
        return view('home', compact('programs', 'advantages'));
    }
}
