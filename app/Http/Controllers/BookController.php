<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ReturnTypeWillChange;
use App\Models\Book;

class BookController extends Controller
{
   public function index(){
    
   $books = Book::all();
    
   Return view('lista-libri', ['books' => $books]);
   }
}
