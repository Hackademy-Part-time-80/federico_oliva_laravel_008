<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ReturnTypeWillChange;
use App\Models\Book;
use App\Http\Requests\BookRequest;

class BookController extends Controller
{
   public function index()
   {

      $books = Book::all();

      return view('lista-libri', ['books' => $books]);
   }

   public function create()
   {
      return view('create');
   }

   public function store(BookRequest $request)
   {
       $path_image = '';
        if ($request->hasFile('image')) {
            $path_image = $request->file('image')->store('covers', 'public');
        }

      Book::create([
         'title' => $request->input('title'),
         'pages' =>  $request->input('pages'),
         'year' =>  $request->input('year'),
         'authors' => $request->input('authors'),
         'image' =>  $path_image
      ]);
      return redirect()->route('showbook')->with('success', 'Libro inserito con successo!');
   }
}
