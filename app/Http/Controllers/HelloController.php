<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    //
    public function index()
    {
        $users = [
            ['nama'=>'Andi','umur'=>30],
            ['nama'=>'Budi','umur'=>25],
            ['nama'=>'Martin','umur'=>20],
        ];
        return view('hello', compact('users'));
    }
}
