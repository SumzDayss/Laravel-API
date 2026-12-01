<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(){
        return book::all();
    }
    public function store(Request $request){
        return book::create($request->all());
    }

}
