<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;


class BookController extends Controller
{
    public function index(){
        $books = Books::all();
        return view('books', ['books' => $books]);
    }
    
    public function create(){
        return view('create');
    }
    public function store(Request $request){
       $validated = $request->validate([
        'title' =>  'required|string',
        'author' => 'required|string',
       ]);
        Post::create($validated);
        return redirect()->route('books');
    }
    public function show(Books $book){
        return view('show', ['book' => $book]);
    }
    
}

