<?php

namespace App\Http\Controllers;

use App\Models\People;
use Illuminate\Http\Request;

class FormController extends Controller
{
    //
    public function index()
    {
        return view('form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'umur'=>'required|numeric|min:1'
        ]);

        $people = People::create([
            "nama"=>$request->nama,
            "umur"=>$request->umur
        ]);

        return redirect('/form');

    }


}
