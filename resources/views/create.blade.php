<x-layout title="Aggiungi Libro">
    <div class="container mx-4">
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <form class="row g-3" action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
            <div class="col-md-4">
                <label for="validationDefault01" class="form-label">Titolo</label>
                <input type="text" class="form-control" id="validationDefault01" name="title" value="{{ old('title')}}">
                @error('title')
                <div class="alert alert-danger" role="alert">
                    A simple danger alert—check it out!
                </div>
                @enderror

            </div>
            <div class="col-md-4">
                <label for="validationDefault02" class="form-label">Quante pagine</label>
                <input type="number" class="form-control" id="validationDefault02" name="pages" value="{{ old('pages')}}">
                @error('pages')
                <div class="alert alert-danger" role="alert">
                    A simple danger alert—check it out!
                </div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="validationDefault03" class="form-label">Anno pubblicazione</label>
                <input type="number" class="form-control" id="validationDefault03" name="year" value="{{ old('year')}}">
                @error('year')
                <div class="alert alert-danger" role="alert">
                    A simple danger alert—check it out!
                </div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="validationDefault03" class="form-label">Autore</label>
                <input type="text" class="form-control" id="validationDefault03" name="authors" value="{{ old('authors')}}">
                @error('authors')
                <div class="alert alert-danger" role="alert">
                    A simple danger alert—check it out!
                </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="formFile" class="form-label">Carica copertina</label>
                <input class="form-control" type="file" name="image" id="formFile">
            </div>
            <div class="col-6">
                <button class="btn btn-primary" type="submit">Aggiungi</button>
            </div class="col-6">
            <div><button type="reset" class="btn btn-danger">Cancella Tutto</button></div>
    </div>
    </form>
</x-layout>