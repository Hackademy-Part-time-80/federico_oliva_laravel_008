<x-layout title="Lista Libri">
  <div>
    <h1>
      LA LISTA DEI LIBRI 
    </h1>
    <p>
        <ul>

            @foreach($books as $book)
            <li>{{$book->title}}</li>
            @endforeach
        </ul>
    </p>
  </div>
</x-layout>