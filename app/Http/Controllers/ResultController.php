<?php

namespace App\Http\Controllers;

use App\Models\People;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    //
    public function index(Request $request){
        $search = $request->search;

        $people = People::when($search,function($query,$value){
            $query->where('nama','like',"%{$value}%");
        })->get();
        return view('result',compact('people'));
    }

    public function edit($id){
        $people = People::all();
        $editPeople = People::findOrFail($id);
        return view('result', compact('people','editPeople'));
    }

    public function update (Request $request, $id){
        $request->validate([
            'nama'=>'required',
            'umur'=>'required|numeric|min:1'
        ]);

        $people = People::findOrFail($id);

        $people->update([
            "nama"=>$request->nama,
            "umur"=>$request->umur
        ]);

        return redirect('/result');
    }

    public function destroy($id){
        $people = People::findOrFail($id);
        $people->delete();
        return redirect('/result');
    }

    public function search(Request $request){
        $search = $request->search;

        $people=People::when($search,function ($query,$search){
            $query->where('nama','like',"%{$search}%")
            ->orWhere('umur','like',"%{$search}%");
        })->get();
        return response()->json($people);
    }
}
