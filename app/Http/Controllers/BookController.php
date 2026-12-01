<?php

namespace App\Http\Controllers;
use App\Models\Book;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return Book::all();
    }

    public function store(Request $request){
        return book::create($request->all());
    }

    public function show(Book $book){
        return $book;
    }
    public function update(Book $book,Request $request){
        $book->update($request->all());
        return $book;
    }
    public function delete(Book $book){
        $book->delete();
    }
}
