<x-layout title="Lista Libri">
  <div>
    <h1>
      LA LISTA DEI LIBRI 
    </h1>
    <p>
        <ul>

            @foreach($books as $book)
            <li>{{$book->title}} <img src="" alt=""></li>
            @endforeach
        </ul>
    </p>
  </div>
  <div>
    <a type="button" href="{{Route('create')}}" class="btn btn-success mx-5">Aggiungi libro</a>
  </div>
  <div>
    @if (session('success'))
         <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-header">
    
    <strong class="me-auto">Eseguito</strong>
    
    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
  </div>
  <div class="toast-body">
    {{session('success')}}
  </div>
</div>
     @endif
  </div>
</x-layout>