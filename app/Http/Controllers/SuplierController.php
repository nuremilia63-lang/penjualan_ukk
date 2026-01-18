<?php

namespace App\Http\Controllers;
use App\Models\Suplier;

use Illuminate\Http\Request;

class SuplierController extends Controller
{
    public function index(){
        $suplier = Suplier::all();
        return view('suplier/data-suplier', compact('suplier'));
    }

    public function create(){
        return view('suplier/form-tambah-suplier');
    }

    public function store(Request $request){
        Suplier::create($request->all());
        return redirect()->route('suplier.index')->with('success','Data Suplier Berhasi di Tambahkan');
    }
}
